<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Once: the amounts entered as "Zession (Vorschusszahlung)" in active
 * contracts become advances, which the statements recoup - the zession itself
 * is only text of the contract. All dated 1 December 2026, as decided.
 *
 * Left out: amounts in EUR or USD (advances are in CHF, there is no rate to
 * go by) and contracts that already have an advance of the same amount.
 */
return new class extends Migration
{
    public function up(): void
    {
        $contracts = DB::table('contracts')->where('status', 'active')->where('has_zession', true)
            ->where('zession_amount', '>', 0)->orderBy('id')->get(['id', 'zession_amount', 'zession_currency']);

        foreach ($contracts as $contract) {
            if (($contract->zession_currency ?: 'CHF') !== 'CHF') continue;

            $amount = round((float) $contract->zession_amount, 2);
            $recorded = DB::table('contract_advances')->where('contract_id', $contract->id)->pluck('amount')
                ->contains(fn ($existing) => abs((float) $existing - $amount) < 0.005);
            if ($recorded) continue;

            DB::table('contract_advances')->insert([
                'contract_id' => $contract->id,
                'date' => '2026-12-01',
                'description' => 'Vorschuss gemäss Zession im Vertrag',
                'amount' => $amount,
                'currency' => 'CHF',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /** Not taken back: the advances may be recouped in a statement by then. */
    public function down(): void
    {
    }
};
