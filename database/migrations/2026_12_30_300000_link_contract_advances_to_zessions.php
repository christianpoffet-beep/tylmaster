<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Which advance stands for the zession of its contract: that one follows the
 * contract from now on (ContractAdvances::syncZession). The existing ones are
 * linked - recorded by the migration before, or by hand with the same amount.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contract_advances', function (Blueprint $table) {
            $table->boolean('from_zession')->default(false)->after('currency');
        });

        $contracts = DB::table('contracts')->where('has_zession', true)->where('zession_amount', '>', 0)
            ->where('zession_currency', 'CHF')->get(['id', 'zession_amount']);
        foreach ($contracts as $contract) {
            $advance = DB::table('contract_advances')->where('contract_id', $contract->id)->orderBy('id')->get(['id', 'amount'])
                ->first(fn ($a) => abs((float) $a->amount - (float) $contract->zession_amount) < 0.005);
            if ($advance) {
                DB::table('contract_advances')->where('id', $advance->id)->update(['from_zession' => true]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('contract_advances', function (Blueprint $table) {
            $table->dropColumn('from_zession');
        });
    }
};
