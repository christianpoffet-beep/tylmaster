<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\ContractTemplate;
use App\Models\Organization;
use App\Models\Release;
use App\Models\RoyaltyLine;
use App\Models\Track;
use App\Services\Royalties\RoyaltyCoverage;
use App\Services\Royalties\RoyaltySettings;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * What a new contract takes over from a product (or a single track): tracks,
 * projects, territory, the start and the parties.
 *
 * The parties are the own label and, facing it, every member of the band as a
 * party of their own; for a publishing contract the publisher and the credited
 * composers and lyricists. A template keeps its say on roles and shares: its
 * artist share is divided among the persons, in the parties as in every right.
 * The statements read a split by the order of the parties, so both are always
 * built together here.
 */
class ContractFromProduct
{
    private const DEFAULT_OWN_SHARE = 20.0;

    /** [own side, other side], per contract language */
    private const ROLES = [
        'label' => [
            'de' => ['Label', 'Künstlerin oder Künstler'], 'en' => ['Label', 'Artist'],
            'fr' => ['Label', 'Artiste'], 'es' => ['Label', 'Artista'],
        ],
        'publishing' => [
            'de' => ['Verlag', 'Urheberin oder Urheber'], 'en' => ['Publisher', 'Author'],
            'fr' => ['Éditeur', 'Auteur'], 'es' => ['Editorial', 'Autor'],
        ],
    ];

    private function __construct(private ?Release $release, private ?Track $track)
    {
    }

    /** From ?release=… or ?track=…; null when neither names an existing one */
    public static function fromRequest(Request $request): ?self
    {
        $release = $request->filled('release')
            ? Release::with(['organizations.contacts', 'projects', 'tracks.organizations.contacts', 'tracks.contacts'])->find($request->integer('release'))
            : null;
        $track = !$release && $request->filled('track')
            ? Track::with(['organizations.contacts', 'projects', 'contacts'])->find($request->integer('track'))
            : null;

        return $release || $track ? new self($release, $track) : null;
    }

    public function title(): string
    {
        $bands = $this->bands()->map->primary_name->filter()->join(' / ') ?: (string) $this->release?->main_artist;
        $title = (string) ($this->release?->title ?? $this->track->display_title);

        return $bands !== '' ? $bands . ' – ' . $title : $title;
    }

    /**
     * The release of the product; without one the first month with usage, so
     * the contract covers everything the statements will settle.
     *
     * @return array{0: ?string, 1: ?string} date and where it comes from
     */
    public function start(): array
    {
        if ($this->release?->release_date) {
            return [$this->release->release_date->format('Y-m-d'), 'Vorschlag: Veröffentlichung des Produkts.'];
        }

        $firstUsage = RoyaltyLine::where(function ($q) {
            $q->whereIn('track_id', $this->tracks()->pluck('id'));
            if ($this->release) $q->orWhere('release_id', $this->release->id);
        })->min('period');

        return $firstUsage
            ? [substr((string) $firstUsage, 0, 10), 'Vorschlag: erste Nutzung bei Rebeat (das Produkt hat kein Veröffentlichungsdatum). Ist das Vertragsdatum bekannt, bitte dieses eintragen.']
            : [null, null];
    }

    public function tracks(): Collection
    {
        return $this->release ? $this->release->tracks : collect([$this->track]);
    }

    public function releases(): Collection
    {
        return collect([$this->release])->filter()->values();
    }

    public function projects(): Collection
    {
        return ($this->release ?? $this->track)->projects;
    }

    public function territory(): array
    {
        return $this->release?->territory ?? [];
    }

    /**
     * Parties, rights and their column labels, one entry per party in each.
     *
     * @return array{parties: array, rights: array, rights_labels: string[]}
     */
    public function terms(?ContractTemplate $template = null): array
    {
        $publishing = $template?->contract_type_slug === 'publishing';
        [$ownRole, $otherRole] = self::ROLES[$publishing ? 'publishing' : 'label'][$template?->language ?? 'de']
            ?? self::ROLES[$publishing ? 'publishing' : 'label']['de'];

        $templateParties = array_values($template?->default_parties ?? []);
        $templateRights = array_values($template?->rights ?? []);
        $labels = array_map('strval', array_values($template?->rights_labels ?? [$template?->rights_label_a, $template?->rights_label_b]));
        $organizations = Organization::with('contacts')->findMany(array_filter(array_column($templateParties, 'organization_id')))->keyBy('id');
        $companyOf = function (array $party) use ($organizations): ?Organization {
            $organization = $organizations[$party['organization_id'] ?? null] ?? null;

            return $organization?->type === 'band' ? null : $organization;
        };

        // The template's slots: null is a slot for the artists
        $size = max(2, count($templateParties), ...array_map(fn ($r) => count($this->splits($r)), $templateRights));
        $slots = array_fill(0, $size, null);
        $ownKey = null;
        foreach ($templateParties as $i => $party) {
            if ($companyOf($party)) {
                $ownKey = $i;
                break;
            }
        }
        // With a party left open, the template's list does not tell which column is whose; the column labels do
        $ownSlot = count($templateParties) < $size ? $this->ownColumn($labels) ?? $ownKey ?? 0 : $ownKey ?? 0;
        $rest = $templateParties;
        if ($ownKey !== null) unset($rest[$ownKey]);
        $free = array_values(array_diff(array_keys($slots), [$ownSlot]));
        $otherTemplateRole = null;
        $templateArtists = [];
        foreach (array_values($rest) as $i => $party) {
            if (!isset($free[$i])) break;
            if ($companyOf($party)) {
                $slots[$free[$i]] = $party; // a further company, e.g. a management, stays
            } else {
                $templateArtists[] = $party;
                $otherTemplateRole ??= ($party['role_label'] ?? null) ?: null;
            }
        }

        $ownTemplate = $ownKey !== null ? $templateParties[$ownKey] : null;
        $own = $this->ownSide($ownTemplate ? $companyOf($ownTemplate) : null, $publishing);
        $artists = $this->artists($publishing);
        // Nobody on the product: whoever the template names, else a slot to pick them in
        if ($artists === []) {
            $artists = array_map(fn ($p) => [$p['organization_id'] ?? null, $p['contact_id'] ?? null], $templateArtists) ?: [[null, null]];
        }

        $streaming = collect($templateRights)->first(fn ($r) => ($r['mode'] ?? 'split') === 'split' && \App\Models\Contract::rightCategory($r) === 'streaming');
        $ownShare = (float) ($ownTemplate['share'] ?? 0);
        if ($ownShare <= 0 || $ownShare >= 100) {
            $ownShare = $streaming ? (float) ($this->splits($streaming)[$ownSlot] ?? 0) : 0.0;
        }
        if ($ownShare <= 0 || $ownShare >= 100) {
            $ownShare = self::DEFAULT_OWN_SHARE;
        }
        $kept = array_sum(array_map(fn ($p) => (float) ($p['share'] ?? 0), array_filter($slots)));
        $artistShares = $this->divide(max(0, 100 - $ownShare - $kept), count($artists));

        // Walk the slots once; the artists all go where the first of theirs is
        $parties = [];
        $columns = []; // per party: [slot, position among the artists or null]
        foreach ($slots as $slot => $party) {
            if ($slot === $ownSlot) {
                $contactId = $own && (int) ($ownTemplate['organization_id'] ?? 0) === $own->id ? ($ownTemplate['contact_id'] ?? null) : null;
                $contactId ??= $own?->contacts->count() === 1 ? $own->contacts->first()->id : null;
                $parties[] = $this->party($own?->id, $contactId, $ownShare, ($ownTemplate['role_label'] ?? null) ?: $ownRole);
                $columns[] = [$slot, null];
            } elseif ($party !== null) {
                $parties[] = $this->party($party['organization_id'] ?? null, $party['contact_id'] ?? null, (float) ($party['share'] ?? 0), $party['role_label'] ?? '');
                $columns[] = [$slot, null];
            } elseif (!collect($columns)->contains(fn ($c) => $c[1] !== null)) {
                foreach ($artists as $i => [$organizationId, $contactId]) {
                    $parties[] = $this->party($organizationId, $contactId, $artistShares[$i], $otherTemplateRole ?? $otherRole);
                    $columns[] = [$slot, $i];
                }
            }
        }
        // A template of companies only leaves the artists no slot
        if (!collect($columns)->contains(fn ($c) => $c[1] !== null)) {
            foreach ($artists as $i => [$organizationId, $contactId]) {
                $parties[] = $this->party($organizationId, $contactId, $artistShares[$i], $otherRole);
                $columns[] = [null, $i];
            }
        }

        $artistSlots = array_keys(array_filter($slots, fn ($p, $slot) => $p === null && $slot !== $ownSlot, ARRAY_FILTER_USE_BOTH));
        $rights = array_map(function (array $right) use ($columns, $artistSlots, $artists) {
            if (($right['mode'] ?? 'split') !== 'split') {
                return $right;
            }
            $splits = $this->splits($right);
            $total = array_sum(array_intersect_key($splits, array_flip($artistSlots)));
            $divided = $this->divide($total, count($artists));
            unset($right['split_a'], $right['split_b']);

            return ['splits' => array_map(fn ($c) => $c[1] !== null ? $divided[$c[1]] : (float) ($splits[$c[0]] ?? 0), $columns)] + $right;
        }, $templateRights);

        // Without rights in the template, the split the statements need
        if ($rights === [] && !$publishing) {
            $rights = [['label' => 'Streaming & Downloads', 'mode' => 'split', 'splits' => array_column($parties, 'share'), 'category' => 'streaming']];
        }

        return [
            'parties' => $parties,
            'rights' => $rights,
            // «Künstler» over one column of several would mislead: left empty, the person's name shows
            'rights_labels' => array_map(fn ($c) => $c[0] === null || ($c[1] !== null && count($artists) > 1) ? '' : ($labels[$c[0]] ?? ''), $columns),
        ];
    }

    /** The bands of the product, else those of its tracks */
    private function bands(): Collection
    {
        $own = $this->owners()->where('type', 'band');

        return ($own->isNotEmpty() ? $own : $this->tracks()->flatMap->organizations->where('type', 'band'))->unique('id')->values();
    }

    private function owners(): Collection
    {
        return ($this->release ?? $this->track)->organizations;
    }

    /**
     * The company the contract is made with: the template's publisher, or the
     * product's own label (one The yelling light owns), else The yelling light.
     */
    private function ownSide(?Organization $templateCompany, bool $publishing): ?Organization
    {
        if ($templateCompany && ($publishing || $templateCompany->type !== 'label')) {
            return $templateCompany;
        }

        $companies = $this->owners()->concat($this->tracks()->flatMap->organizations);
        if ($publishing && $publisher = $companies->firstWhere('type', 'publishing')) {
            return $publisher;
        }

        $coverage = app(RoyaltyCoverage::class);

        return $companies->where('type', 'label')->first(fn ($label) => $coverage->isOwn($label))
            ?? $templateCompany
            ?? RoyaltySettings::ownOrganization()?->load('contacts');
    }

    /** @return array<int, array{0: ?int, 1: ?int}> organization and contact id */
    private function artists(bool $publishing): array
    {
        if ($publishing) {
            $authors = $this->tracks()->flatMap->contacts
                ->filter(fn (Contact $c) => in_array($c->pivot->role, ['composer', 'lyricist'], true))->unique('id');
            if ($authors->isNotEmpty()) {
                return $authors->map(fn (Contact $c) => [null, $c->id])->values()->all();
            }
        }

        return $this->bands()->flatMap(fn (Organization $band) => $band->contacts->isEmpty()
            ? [[$band->id, null]]
            : $band->contacts->map(fn (Contact $c) => [$band->id, $c->id])->all())->values()->all();
    }

    private function party(int|string|null $organizationId, int|string|null $contactId, float $share, string $role): array
    {
        return [
            'type' => $organizationId || !$contactId ? 'organization' : 'contact',
            'organization_id' => (string) $organizationId,
            'contact_id' => (string) $contactId,
            'share' => $share,
            'role_label' => $role,
        ];
    }

    /** @return float[] */
    private function splits(array $right): array
    {
        if (($right['mode'] ?? 'split') !== 'split') {
            return [];
        }

        return array_map('floatval', array_values($right['splits'] ?? [$right['split_a'] ?? 0, $right['split_b'] ?? 0]));
    }

    /** The column whose label names the company: «Label», «Verlag» … */
    private function ownColumn(array $labels): ?int
    {
        foreach ($labels as $i => $label) {
            if (preg_match('/^\s*(label|verlag|publish)/iu', $label)) {
                return $i;
            }
        }

        return null;
    }

    /** Even parts to the cent that add up exactly; the first takes the rest. @return float[] */
    private function divide(float $total, int $count): array
    {
        $cents = (int) round($total * 100);
        $part = intdiv($cents, $count);
        $parts = array_fill(0, $count, $part / 100);
        $parts[0] = ($cents - $part * ($count - 1)) / 100;

        return $parts;
    }
}
