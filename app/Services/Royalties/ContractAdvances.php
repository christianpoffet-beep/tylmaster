<?php

namespace App\Services\Royalties;

use App\Models\Contract;
use App\Models\ContractAdvance;
use App\Models\RoyaltyStatement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * The advances of the contracts: recorded from their zession, and an overview
 * of what was opened, recouped and is still open.
 *
 * Advances are recouped per contract, not one by one - so the overview keeps
 * an account per contract.
 */
class ContractAdvances
{
    public const ZESSION_TEXT = 'Vorschuss gemäss Zession im Vertrag';

    /**
     * After saving a contract: its zession becomes an advance as soon as the
     * contract is active, and the advance follows when the zession changes.
     * Only acts on such a change, so an advance deleted or adjusted by hand is
     * not brought back by saving the contract again. What a statement has
     * recouped already is left alone.
     *
     * @return string|null what the user should know
     */
    public function syncZession(Contract $contract): ?string
    {
        if ($contract->status !== 'active'
            || !($contract->wasRecentlyCreated || $contract->wasChanged(['has_zession', 'zession_amount', 'zession_currency', 'status']))) {
            return null;
        }

        $amount = $contract->has_zession ? round((float) $contract->zession_amount, 2) : 0.0;
        $currency = $contract->zession_currency ?: 'CHF';
        $linked = $contract->advances()->where('from_zession', true)->first();
        $zessionChanged = $contract->wasRecentlyCreated || $contract->wasChanged(['has_zession', 'zession_amount', 'zession_currency']);
        $wanted = $amount > 0 && $currency === 'CHF';
        $foreign = $amount > 0 && !$wanted
            ? "Die Zession lautet auf {$currency} und wird nicht automatisch verrechnet. Bitte den Betrag in CHF unter «Vorschüsse & verrechenbare Kosten» erfassen." : null;

        if ($linked) {
            if (!$zessionChanged || ($wanted && abs((float) $linked->amount - $amount) < 0.005)) return $foreign;
            if ($this->recouped([$contract->id])->isNotEmpty()) {
                return 'Aus diesem Vertrag wurde schon ein Vorschuss verrechnet. Der erfasste Vorschuss bleibt darum unverändert – bitte unter «Vorschüsse & verrechenbare Kosten» prüfen.';
            }
            if ($wanted) {
                $linked->update(['amount' => $amount]);

                return 'Der Vorschuss wurde an die Zession angepasst.';
            }
            $linked->delete();

            return $foreign ?? 'Der Vorschuss aus der Zession wurde entfernt.';
        }

        if (!$wanted) return $foreign;

        // Recorded by hand already: that one stands for the zession
        $same = $contract->advances()->get()->first(fn (ContractAdvance $a) => abs((float) $a->amount - $amount) < 0.005);
        if ($same) {
            $same->update(['from_zession' => true]);

            return null;
        }

        // An amendment carrying on the zession of the contract it replaces: the same money, not a second advance
        if ($contract->supersedes?->advances()->get()->contains(fn (ContractAdvance $a) => $a->from_zession && abs((float) $a->amount - $amount) < 0.005)) {
            return 'Die Zession ist schon beim ersetzten Vertrag als Vorschuss erfasst und wurde nicht nochmals erfasst. Ist dort noch etwas offen, bitte den Rest hier unter «Vorschüsse & verrechenbare Kosten» erfassen und beim alten Vertrag entsprechend kürzen.';
        }

        // Opened when the contract begins; the date can be changed on the contract page
        $date = $contract->start_date ?? now('Europe/Zurich');
        $contract->advances()->create([
            'date' => $date->toDateString(),
            'description' => self::ZESSION_TEXT,
            'amount' => $amount,
            'currency' => 'CHF',
            'from_zession' => true,
        ]);

        return 'Die Zession ist als Vorschuss von CHF ' . number_format($amount, 2, '.', "'") . " mit Datum {$date->format('d.m.Y')}"
            . ($contract->start_date ? ' (Vertragsbeginn)' : ' (heute, der Vertrag hat kein Startdatum)') . ' erfasst.';
    }

    /**
     * One account per contract with an advance or a zession: its movements by
     * date (opened +, recouped by a final statement -) and what is open.
     *
     * @return Collection<int, object{contract: Contract, movements: Collection, advanced: float, recouped: float, open: float, note: ?string}>
     */
    public function accounts(): Collection
    {
        $recouped = $this->recouped();
        $contracts = Contract::with(['advances', 'parties.organization', 'parties.contact', 'releases.organizations', 'tracks'])
            ->where(fn ($q) => $q->whereHas('advances')
                ->orWhere(fn ($z) => $z->where('has_zession', true)->where('zession_amount', '>', 0))
                ->orWhereIn('id', $recouped->pluck('contract_id')->unique()))
            ->orderBy('title')->get();
        $byContract = $recouped->groupBy('contract_id');

        return $contracts->map(function (Contract $contract) use ($byContract) {
            $opened = $contract->advances->toBase()->map(fn (ContractAdvance $a) => (object) [
                'date' => $a->date->toDateString(), 'type' => $a->from_zession ? 'zession' : 'advance', 'text' => $a->description,
                'amount' => (float) $a->amount, 'recorded_at' => $a->created_at, 'statement_id' => null,
            ]);
            $settled = ($byContract[$contract->id] ?? collect())->map(fn ($r) => (object) [
                'date' => substr((string) $r->statement_date, 0, 10), 'type' => 'recouped', 'text' => $r->title,
                'amount' => -round((float) $r->recouped, 2), 'recorded_at' => null, 'statement_id' => $r->statement_id,
            ]);

            $balance = 0.0;
            $movements = $opened->concat($settled)->sortBy(fn ($m) => [$m->date, $m->type === 'recouped' ? 1 : 0])->values()
                ->each(function ($m) use (&$balance) {
                    $balance = round($balance + $m->amount, 2);
                    $m->balance = $balance;
                });

            return (object) [
                'contract' => $contract,
                'movements' => $movements,
                'advanced' => round($opened->sum('amount'), 2),
                'recouped' => round(-$settled->sum('amount'), 2),
                'open' => max(0.0, $balance),
                'note' => $this->note($contract),
            ];
        })->sortBy([fn ($a, $b) => $b->open <=> $a->open])->values();
    }

    /**
     * Accounts matching a search: every word in an artist, product, track or
     * contract, and an advance opened within the dates.
     */
    public function search(Collection $accounts, string $text, ?string $from, ?string $to): Collection
    {
        $fold = fn (string $s) => mb_strtolower(Str::ascii($s, 'de'));
        $words = preg_split('/\s+/', $fold(trim($text)), -1, PREG_SPLIT_NO_EMPTY);

        return $accounts->filter(function ($account) use ($words, $from, $to, $fold) {
            if ($from || $to) {
                $opened = $account->movements->contains(fn ($m) => $m->type !== 'recouped'
                    && (!$from || $m->date >= $from) && (!$to || $m->date <= $to));
                if (!$opened) return false;
            }
            if (!$words) return true;

            $contract = $account->contract;
            $haystack = $fold(collect([$contract->title, $contract->contract_number])
                ->concat($contract->parties->flatMap(fn ($p) => [...($p->organization?->names ?? []), $p->contact?->full_name]))
                ->concat($contract->releases->flatMap(fn ($r) => [$r->title, $r->main_artist_display]))
                ->concat($contract->tracks->pluck('title'))
                ->filter()->join(' | '));

            return collect($words)->every(fn ($word) => str_contains($haystack, $word));
        })->values();
    }

    /** Why (part of) a contract's advances will not be recouped as things stand */
    private function note(Contract $contract): ?string
    {
        $zession = $contract->has_zession && (float) $contract->zession_amount > 0
            && !$contract->advances->contains('from_zession', true);

        return match (true) {
            !in_array($contract->status, Contract::SETTLING_STATUSES, true) => 'Der Vertrag ist ein Entwurf. Verrechnet wird erst, wenn er aktiv ist.',
            !$contract->coversRecordings() => 'Verlagsvertrag: Die Rebeat-Abrechnungen verrechnen ihn nicht.',
            $zession && ($contract->zession_currency ?: 'CHF') !== 'CHF' => "Die Zession lautet auf {$contract->zession_currency}. Bitte beim Vertrag in CHF als Vorschuss erfassen.",
            $zession => 'Die Zession ist nicht als Vorschuss erfasst. Beim Vertrag prüfen, ob das so stimmt.',
            default => null,
        };
    }

    /** What final statements recouped, per contract and statement */
    private function recouped(?array $contractIds = null): Collection
    {
        return DB::table('royalty_statement_items as i')
            ->join('royalty_statements as s', 's.id', '=', 'i.royalty_statement_id')
            ->where('s.status', RoyaltyStatement::FINAL)->where('i.recouped', '>', 0)->whereNotNull('i.contract_id')
            ->when($contractIds !== null, fn ($q) => $q->whereIn('i.contract_id', $contractIds))
            ->groupBy('i.contract_id', 's.id', 's.title', 's.statement_date')
            ->selectRaw('i.contract_id, s.id as statement_id, s.title, s.statement_date, sum(i.recouped) as recouped')
            ->get();
    }
}
