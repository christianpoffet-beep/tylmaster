<?php

namespace Tests\Feature\Smoke;

use App\Models\Contract;
use App\Models\ContractTemplate;
use App\Models\ContractType;
use App\Models\User;
use App\Services\ContractConditions;
use App\Services\ContractPlaceholders;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Notice period, statement dates, payout threshold and place of jurisdiction
 * have fields of their own: stored without a language, printed in the
 * contract's, with a standard from the settings.
 */
class ContractConditionsTest extends TestCase
{
    use RefreshDatabase;

    private const TEXT = '{notice_period} / {billing_date} / {billing_period_end} / {payout_threshold} / {jurisdiction}';

    protected function setUp(): void
    {
        parent::setUp();
        ContractType::firstOrCreate(['slug' => 'label'], ['name' => 'Label', 'sort_order' => 1]);
    }

    private function contract(string $language, array $values): Contract
    {
        return Contract::create([
            'title' => 'Deal', 'type' => 'label', 'status' => 'draft', 'language' => $language,
            'placeholder_values' => collect($values)->map(fn ($value, $key) => compact('key', 'value'))->values()->all(),
        ]);
    }

    public function test_the_conditions_are_written_out_in_the_contract_language(): void
    {
        $expected = [
            'de' => 'drei Wochen / 15. Dezember / 31. Dezember / CHF 100 / Winterthur',
            'en' => 'three weeks / 15 December / 31 December / CHF 100 / Winterthur',
            'fr' => 'trois semaines / 15 décembre / 31 décembre / CHF 100 / Winterthur',
            'es' => 'tres semanas / 15 de diciembre / 31 de diciembre / CHF 100 / Winterthur',
        ];
        foreach ($expected as $language => $text) {
            $this->assertSame($text, $this->contract($language, ContractConditions::defaults())->fillPlaceholders(self::TEXT), $language);
        }
    }

    public function test_special_forms_and_own_wording(): void
    {
        $this->assertSame('einen Monat', ContractConditions::format('notice_period', 'P1M'));
        $this->assertSame('30 Tage', ContractConditions::format('notice_period', 'P30D'));
        $this->assertSame('31. Dezember des Vorjahres', ContractConditions::format('billing_period_end', '--12-31/prev'));
        $this->assertSame('1er janvier', ContractConditions::format('billing_date', '--01-01', 'fr'));
        $this->assertSame("CHF 1'250.50", ContractConditions::format('payout_threshold', 'CHF:1250.5'));
        $this->assertSame('sechs Monate auf Jahresende', ContractConditions::format('notice_period', 'sechs Monate auf Jahresende'));
    }

    public function test_the_sentence_around_a_condition_reads_right(): void
    {
        $contract = $this->contract('de', ['notice_period' => 'P3M', 'payout_threshold' => 'CHF:100']);

        $this->assertSame(
            'Eine Frist von drei Monaten, von mindestens drei Monaten. Die Frist beträgt drei Monate.',
            $contract->fillPlaceholders('Eine Frist von {notice_period}, von mindestens {notice_period}. Die Frist beträgt {notice_period}.')
        );
        $this->assertSame(
            'Ab CHF 100, ab CHF 100, ab 100 Franken.',
            $contract->fillPlaceholders('Ab {payout_threshold}, ab CHF {payout_threshold}, ab {payout_threshold} Franken.')
        );
    }

    public function test_every_automatic_placeholder_has_a_menu_label(): void
    {
        $this->assertSame(array_keys(ContractPlaceholders::AUTOMATIC), array_keys(ContractPlaceholders::LABELS));
    }

    public function test_the_standard_is_kept_in_the_settings_and_saved_contracts_stay(): void
    {
        $contract = $this->contract('de', ContractConditions::defaults());
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/settings/contract-conditions')->assertOk()->assertSee('Abrechnungsperiode bis');
        $this->actingAs($user)->post('/admin/settings/contract-conditions', [
            'conditions_submitted' => '1',
            'conditions' => [
                'jurisdiction' => ['key' => 'jurisdiction', 'value' => 'Zürich'],
                'billing_date' => ['key' => 'billing_date', 'value' => ''],
                'other' => ['key' => 'other', 'value' => 'x'],
            ],
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertEquals(
            ['notice_period' => 'P3W', 'billing_date' => '', 'billing_period_end' => '--12-31', 'payout_threshold' => 'CHF:100', 'jurisdiction' => 'Zürich'],
            ContractConditions::defaults()
        );
        $this->assertSame('Winterthur', $contract->fresh()->fillPlaceholders('{jurisdiction}'));
    }

    public function test_a_date_that_does_not_exist_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/settings/contract-conditions', [
            'conditions_submitted' => '1',
            'conditions' => ['billing_date' => ['key' => 'billing_date', 'value' => '--02-31']],
        ])->assertSessionHasErrors('conditions.billing_date.value');

        $this->assertSame('--12-15', ContractConditions::defaults()['billing_date']);
    }

    public function test_a_template_stores_only_the_conditions_it_changes(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/contract-templates', [
            'name' => 'Publishing', 'contract_type_slug' => 'label', 'language' => 'de',
            'default_placeholder_values_submitted' => '1',
            'default_placeholder_values' => [
                'notice_period' => ['key' => 'notice_period', 'value' => 'P6M'],
                'jurisdiction' => ['key' => 'jurisdiction', 'value' => ''],
                0 => ['key' => 'album_budget', 'value' => ''],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSame(
            [['key' => 'notice_period', 'value' => 'P6M'], ['key' => 'album_budget', 'value' => '']],
            ContractTemplate::where('name', 'Publishing')->firstOrFail()->default_placeholder_values
        );
    }
}
