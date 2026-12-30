<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * «Label-Standard» used to give the artist the label's share (20/80 under
 * «Künstler», «Label»). Templates saved with it hand that on to every new
 * contract: they get the corrected values, 20 % for the label.
 *
 * Only templates that still have the old streaming split are touched. Rights
 * changed by hand keep what each side gets. Contracts stay as they are.
 */
return new class extends Migration
{
    private const LABELS = ['Künstler', 'Label'];

    /** Old [artist, label] => new [artist, label] */
    private const SPLITS = [
        'Streaming & Downloads' => [[20, 80], [80, 20]],
        'Physische Verkäufe' => [[15, 85], [80, 20]],
        'Merchandising' => [[70, 30], [80, 20]],
        'Sonstige Einnahmen' => [[50, 50], [80, 20]],
    ];

    public function up(): void
    {
        foreach (DB::table('contract_templates')->whereNotNull('rights')->get() as $template) {
            $rights = json_decode($template->rights, true);
            $labels = json_decode($template->rights_labels ?? 'null', true) ?: [$template->rights_label_a, $template->rights_label_b];
            if (!is_array($rights) || array_map(fn ($l) => trim((string) $l), array_values($labels)) !== self::LABELS) continue;

            $hasOldStreaming = collect($rights)->contains(fn ($r) => ($r['label'] ?? '') === 'Streaming & Downloads'
                && ($r['mode'] ?? 'split') === 'split' && $this->splits($r) == [20, 80]);
            if (!$hasOldStreaming) continue;

            // The columns follow the parties: label first, unless the template lists it second
            $labelFirst = !$this->labelIsSecondParty(json_decode($template->default_parties ?? 'null', true) ?: []);

            $rights = array_map(function (array $right) use ($labelFirst) {
                $name = $right['label'] ?? '';
                if (($right['mode'] ?? 'split') !== 'split') {
                    if ($name === 'Aufführungsrechte' && ($right['custom_text'] ?? '') === 'gemäss Verwertungsgesellschaft') {
                        $right['label'] = 'Urheberrechte (Aufführungs- und mechanische Rechte)';
                    }

                    return $right;
                }

                $splits = $this->splits($right);
                if (isset(self::SPLITS[$name]) && $splits == self::SPLITS[$name][0]) {
                    $splits = self::SPLITS[$name][1];
                }
                if ($labelFirst) $splits = array_reverse($splits);

                return ['splits' => $splits, 'split_a' => $splits[0], 'split_b' => $splits[1]] + $right;
            }, $rights);

            $labels = $labelFirst ? array_reverse(self::LABELS) : self::LABELS;
            DB::table('contract_templates')->where('id', $template->id)->update([
                'rights' => json_encode($rights),
                'rights_labels' => json_encode($labels),
                'rights_label_a' => $labels[0],
                'rights_label_b' => $labels[1],
            ]);
        }
    }

    public function down(): void
    {
        // The old values were wrong: nothing to go back to
    }

    /** @return float[] */
    private function splits(array $right): array
    {
        $splits = array_values($right['splits'] ?? [$right['split_a'] ?? 0, $right['split_b'] ?? 0]);

        return [(float) ($splits[0] ?? 0), (float) ($splits[1] ?? 0)];
    }

    private function labelIsSecondParty(array $parties): bool
    {
        $isLabel = fn (int $i) => !empty($parties[$i]['organization_id'])
            && DB::table('organizations')->where('id', $parties[$i]['organization_id'])->value('type') === 'label';

        return !$isLabel(0) && $isLabel(1);
    }
};
