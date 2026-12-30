<?php

namespace App\Services\Royalties;

use App\Models\Contract;
use App\Models\RoyaltyLine;
use App\Models\RoyaltyStatement;
use App\Models\RoyaltyStatementItem as Item;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * The usage behind the share of one party: which month, country, service and
 * subscription earned what - summed up for the PDF, line by line as CSV.
 *
 * A statement item is the share in one track under one contract. It is spread
 * over the reported lines of that track by their EUR, the way it was made up,
 * so the details always add up to the statement. Which months belong to which
 * contract follows the rule of the calculator.
 */
class RoyaltyStatementDetails
{
    /** The breakdowns of the PDF, in this order */
    public const BREAKDOWNS = ['month' => 'Monat', 'portal' => 'Dienst', 'subscription' => 'Dienst und Abotyp', 'country' => 'Land', 'kind' => 'Art'];

    private const CSV_HEADER = ['Datum', 'Künstler', 'Titel', 'ISRC', 'Land', 'Dienst', 'Abotyp', 'Art', 'Nutzungen',
        'Nutzung EUR', 'Erlös CHF', 'Anteil %', 'Anteil CHF', 'Vertrag'];

    /**
     * @param array $result as RoyaltyStatementDocument::prepare gives it
     * @return array<string, Collection<int, object{name: string, quantity: int, usage: float, amount: float}>>
     */
    public function breakdowns(RoyaltyStatement $statement, object $party, array $result): array
    {
        $shares = $this->shares($statement, $party, $result['items']);
        $sums = array_fill_keys(array_keys(self::BREAKDOWNS), []);

        $rows = $this->lines($statement, $party)
            ->selectRaw('track_id, release_id, period, country, portal, stream_type, sales_type, sales_category, sum(quantity) as quantity, sum(amount) as eur')
            ->groupBy('track_id', 'release_id', 'period', 'country', 'portal', 'stream_type', 'sales_type', 'sales_category')
            ->toBase()->cursor();
        foreach ($rows as $row) {
            if (!$share = $shares[self::key($row)][substr((string) $row->period, 0, 7)] ?? null) continue;

            $portal = RoyaltyUsage::label('portal', $row->portal);
            $names = [
                'month' => substr((string) $row->period, 0, 7),
                'portal' => $portal,
                'subscription' => $portal . ' · ' . RoyaltyUsage::label('stream_type', $row->stream_type),
                'country' => RoyaltyUsage::label('country', $row->country),
                'kind' => RoyaltyUsage::KINDS[RoyaltyUsage::kind($row->sales_type, $row->sales_category)],
            ];
            foreach ($names as $breakdown => $name) {
                $sums[$breakdown][$name] ??= (object) ['name' => $name, 'quantity' => 0, 'usage' => 0.0, 'amount' => 0.0];
                $sums[$breakdown][$name]->quantity += (int) $row->quantity;
                $sums[$breakdown][$name]->usage += (float) $row->eur;
                $sums[$breakdown][$name]->amount += (float) $row->eur * $share->rate;
            }
        }

        $breakdowns = array_map(fn (array $rows) => collect($rows)->sortByDesc('amount')->values(), $sums);
        $breakdowns['month'] = collect($sums['month'])->sortBy('name')->values()
            ->each(fn ($row) => $row->name = substr($row->name, 5, 2) . '.' . substr($row->name, 0, 4));

        return $breakdowns;
    }

    /** Every reported line as CSV (UTF-8 with BOM and semicolons, as Excel opens it) */
    public function csv(RoyaltyStatement $statement, object $party, array $result): string
    {
        $shares = $this->shares($statement, $party, $result['items']);
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, self::CSV_HEADER, ';', '"', '');

        $rows = $this->lines($statement, $party)->orderBy('period')->orderBy('track_id')->orderByDesc('amount')->orderBy('id')->toBase()->cursor();
        foreach ($rows as $row) {
            if (!$share = $shares[self::key($row)][substr((string) $row->period, 0, 7)] ?? null) continue;

            $item = $share->item;
            fputcsv($handle, [
                // Rebeat reports by month: the last day of it
                ($row->sales_date ? Carbon::parse($row->sales_date) : Carbon::parse($row->period)->endOfMonth())->format('d.m.Y'),
                self::text($row->artist),
                self::text($item->track?->display_title ?? $item->release?->title ?? $row->title),
                self::text($row->isrc),
                RoyaltyUsage::label('country', $row->country),
                self::text(RoyaltyUsage::label('portal', $row->portal)),
                self::text(RoyaltyUsage::label('stream_type', $row->stream_type)),
                RoyaltyUsage::KINDS[RoyaltyUsage::kind($row->sales_type, $row->sales_category)],
                (int) $row->quantity,
                self::number((float) $row->amount),
                self::number((float) $row->amount * $result['factor']),
                rtrim(rtrim(number_format($item->percent, 2, '.', ''), '0'), '.'),
                self::number((float) $row->amount * $share->rate),
                self::text($item->contract ? ($item->contract->contract_number ?: $item->contract->title) : 'ohne Vertrag'),
            ], ';', '"', '');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    /** The usage of the party's tracks and products in this statement */
    private function lines(RoyaltyStatement $statement, object $party): Builder
    {
        $query = $statement->is_final
            ? RoyaltyLine::where('royalty_statement_id', $statement->id)
            : RoyaltyStatementCalculator::openLines($statement);

        return $query->where(fn ($q) => $q
            ->whereIn('track_id', $party->items->pluck('track_id')->filter()->unique()->values())
            ->orWhere(fn ($w) => $w->whereNull('track_id')
                ->whereIn('release_id', $party->items->whereNull('track_id')->pluck('release_id')->filter()->unique()->values())));
    }

    /**
     * Per track (or product) and month the party's item and its CHF per EUR
     * of usage; months settled under a contract without the party are left out.
     *
     * @return array<string, array<string, object{item: Item, rate: float}>>
     */
    private function shares(RoyaltyStatement $statement, object $party, Collection $allItems): array
    {
        $contracts = $allItems->groupBy(fn (Item $i) => self::key($i))
            ->map(fn (Collection $items) => $items->unique(fn (Item $i) => (string) $i->contract_id)->values());
        $own = $party->items->groupBy(fn (Item $i) => self::key($i));

        $months = $this->lines($statement, $party)->selectRaw('track_id, release_id, period, sum(amount) as eur')
            ->groupBy('track_id', 'release_id', 'period')->toBase()->get()->groupBy(fn ($row) => self::key($row));

        $shares = [];
        foreach ($own as $key => $items) {
            $eur = [];
            $assigned = [];
            foreach ($months[$key] ?? [] as $row) {
                $contractId = $this->contractId($contracts[$key], Carbon::parse($row->period)->startOfMonth());
                $index = $items->search(fn (Item $i) => (string) $i->contract_id === $contractId);
                if ($index === false) continue;
                $eur[$index] = ($eur[$index] ?? 0) + (float) $row->eur;
                $assigned[substr((string) $row->period, 0, 7)] = $index;
            }

            foreach ($items as $index => $item) {
                // Statements finalized before 2026-12-30 count the usage of a band once per member in the contract
                $sum = $eur[$index] ?? 0.0;
                $times = abs($sum) > 0.000001 ? max(1, (int) round($item->usage_amount / $sum)) : 1;
                if (abs($item->usage_amount - $sum * $times) > 0.01) {
                    throw new RoyaltyStatementException('Die Details zu «' . ($item->track?->display_title ?? $item->release?->title ?? 'ohne Track')
                        . "» ({$party->name}) ergeben nicht mehr die Beträge der Abrechnung. Wurden seither Verträge oder die Zuordnung der Nutzung geändert? "
                        . 'Das Deckblatt ist davon nicht betroffen.');
                }
            }
            foreach ($assigned as $month => $index) {
                $shares[$key][$month] = (object) ['item' => $items[$index],
                    'rate' => abs($eur[$index]) > 0.000001 ? $items[$index]->amount / $eur[$index] : 0.0];
            }
        }

        return $shares;
    }

    /** The contract a month was settled by, among those of the track in this statement ('' = none) */
    private function contractId(Collection $items, Carbon $month): string
    {
        if ($items->count() === 1) return (string) $items->first()->contract_id;

        return (string) RoyaltyStatementCalculator::validContracts($items->pluck('contract')->filter(), $month)->first()?->id;
    }

    /** Usage without a track counts for its product */
    private static function key(object $row): string
    {
        return $row->track_id ? "track-{$row->track_id}" : "release-{$row->release_id}";
    }

    private static function number(float $value): string
    {
        return number_format($value, 6, '.', '');
    }

    /** Text from outside must not run as a formula in Excel */
    private static function text(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t]/', $value) ? "'" . $value : $value;
    }
}
