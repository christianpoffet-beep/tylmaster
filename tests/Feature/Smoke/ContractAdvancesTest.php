<?php

namespace Tests\Feature\Smoke;

use App\Models\Contract;
use App\Models\ContractAdvance;
use App\Models\ContractType;
use App\Models\Organization;
use App\Models\RoyaltyStatement;
use App\Models\User;
use App\Services\Royalties\ContractAdvances;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** A zession becomes an advance by itself, and the overview shows what was opened and recouped. */
class ContractAdvancesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Organization $label;
    private Organization $band;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        ContractType::firstOrCreate(['slug' => 'label'], ['name' => 'Label']);
        $this->label = Organization::create(['type' => 'label', 'names' => ['The yelling light']]);
        $this->band = Organization::create(['type' => 'band', 'names' => ['Tar Pond']]);
    }

    private function form(array $data = []): array
    {
        return $data + [
            'title' => 'Tar Pond – Coroner', 'type' => 'label', 'status' => 'active', 'start_date' => '2026-09-01',
            'has_zession' => '1', 'zession_amount' => '300', 'zession_currency' => 'CHF',
            'parties' => [
                ['type' => 'organization', 'organization_id' => $this->label->id, 'share' => 20],
                ['type' => 'organization', 'organization_id' => $this->band->id, 'share' => 80],
            ],
        ];
    }

    private function recoup(Contract $contract, float $amount, string $status = RoyaltyStatement::FINAL): RoyaltyStatement
    {
        $statement = RoyaltyStatement::create(['title' => "Abrechnung {$status}", 'statement_date' => '2027-12-15',
            'period_from' => '2026-01-01', 'period_to' => '2026-12-31', 'status' => $status]);
        $statement->items()->create(['role' => 'artist', 'organization_id' => $this->band->id, 'contract_id' => $contract->id,
            'quantity' => 1, 'usage_amount' => 1, 'base_amount' => 1, 'percent' => 80, 'amount' => $amount, 'recouped' => $amount]);

        return $statement;
    }

    public function test_the_zession_of_an_active_contract_is_recorded_once_and_followed(): void
    {
        $this->travelTo('2027-02-03 12:00:00');
        $this->actingAs($this->user)->post('/admin/contracts', $this->form())->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Vertrag erstellt. Die Zession ist als Vorschuss von CHF 300.00 mit Datum 01.09.2026 (Vertragsbeginn) erfasst.');
        $contract = Contract::sole();
        $advance = $contract->advances()->sole();
        $this->assertSame(['2026-09-01', 300.0, true], [$advance->date->toDateString(), (float) $advance->amount, $advance->from_zession]);

        // Saved again unchanged: nothing happens, also when the advance was adjusted by hand
        $this->actingAs($this->user)->put("/admin/contract-advances/{$advance->id}", ['date' => '2027-01-15', 'description' => 'Rest', 'amount' => '250'])
            ->assertSessionHas('success', 'Vorschuss geändert.');
        $this->actingAs($this->user)->put("/admin/contracts/{$contract->id}", $this->form())->assertSessionHas('success', 'Vertrag aktualisiert.');
        $this->assertSame([250.0, '2027-01-15'], [(float) $contract->advances()->sole()->amount, $contract->advances()->sole()->date->toDateString()]);

        // Another amount: the advance follows and keeps its date
        $this->actingAs($this->user)->put("/admin/contracts/{$contract->id}", $this->form(['zession_amount' => '400']))->assertSessionHasNoErrors();
        $this->assertSame([400.0, '2027-01-15'], [(float) $contract->advances()->sole()->amount, $contract->advances()->sole()->date->toDateString()]);

        // Recouped from: left alone
        $statement = $this->recoup($contract, 100);
        $this->actingAs($this->user)->put("/admin/contracts/{$contract->id}", $this->form(['zession_amount' => '50']))->assertSessionHasNoErrors();
        $this->assertSame(400.0, (float) $contract->advances()->sole()->amount);
        $statement->delete();

        // No zession any more
        $this->actingAs($this->user)->put("/admin/contracts/{$contract->id}", $this->form(['has_zession' => '0']))->assertSessionHasNoErrors();
        $this->assertSame(0, ContractAdvance::count());
    }

    public function test_without_a_start_date_the_advance_is_dated_today(): void
    {
        $this->travelTo('2027-02-03 12:00:00');
        $this->actingAs($this->user)->post('/admin/contracts', $this->form(['start_date' => null]))->assertSessionHasNoErrors();
        $this->assertSame('2027-02-03', ContractAdvance::sole()->date->toDateString());
        $this->assertStringContainsString('03.02.2027 (heute, der Vertrag hat kein Startdatum)', session('success'));
    }

    public function test_an_advance_deleted_by_hand_does_not_come_back(): void
    {
        $this->actingAs($this->user)->post('/admin/contracts', $this->form())->assertSessionHasNoErrors();
        $contract = Contract::sole();
        $this->actingAs($this->user)->delete('/admin/contract-advances/' . $contract->advances()->sole()->id)->assertRedirect();
        $this->actingAs($this->user)->put("/admin/contracts/{$contract->id}", $this->form(['title' => 'Neu']))->assertSessionHasNoErrors();
        $this->assertSame(0, ContractAdvance::count());
    }

    public function test_drafts_wait_and_other_currencies_are_pointed_out(): void
    {
        $this->actingAs($this->user)->post('/admin/contracts', $this->form(['status' => 'draft']))->assertSessionHasNoErrors();
        $contract = Contract::sole();
        $this->assertSame(0, ContractAdvance::count());

        // Recorded by hand meanwhile: activating the contract does not double it
        $contract->advances()->create(['date' => '2026-05-01', 'description' => 'Von Hand', 'amount' => 300]);
        $this->actingAs($this->user)->put("/admin/contracts/{$contract->id}", $this->form())->assertSessionHasNoErrors();
        $this->assertSame(['Von Hand', true], [$contract->advances()->sole()->description, $contract->advances()->sole()->from_zession]);

        $this->actingAs($this->user)->post('/admin/contracts', $this->form(['zession_currency' => 'EUR']))->assertSessionHasNoErrors();
        $this->assertStringContainsString('Die Zession lautet auf EUR', session('success'));
        $this->assertSame(1, ContractAdvance::count());
    }

    public function test_an_amendment_does_not_record_the_same_zession_twice(): void
    {
        $this->actingAs($this->user)->post('/admin/contracts', $this->form())->assertSessionHasNoErrors();
        $old = Contract::sole();
        $this->actingAs($this->user)->post('/admin/contracts', $this->form(['title' => 'Nachtrag', 'supersedes_id' => $old->id]))->assertSessionHasNoErrors();
        $this->assertStringContainsString('schon beim ersetzten Vertrag', session('success'));
        $this->assertSame($old->id, ContractAdvance::sole()->contract_id);
    }

    public function test_the_migration_links_the_advances_there_are(): void
    {
        $contract = Contract::create(['title' => 'A', 'type' => 'label', 'status' => 'active', 'has_zession' => true, 'zession_amount' => 300, 'zession_currency' => 'CHF']);
        $contract->advances()->create(['date' => '2026-12-01', 'description' => 'Mastering', 'amount' => 50]);
        $contract->advances()->create(['date' => '2026-12-01', 'description' => 'Zession', 'amount' => 300]);

        $migration = require database_path('migrations/2026_12_30_300000_link_contract_advances_to_zessions.php');
        $migration->down();
        $migration->up();

        $this->assertSame(['Zession'], ContractAdvance::where('from_zession', true)->pluck('description')->all());
    }

    public function test_the_overview_is_searched_by_artist_product_and_dates(): void
    {
        $make = function (string $title, Organization $band, string $product, string $date) {
            $contract = Contract::create(['title' => $title, 'type' => 'label', 'status' => 'active']);
            $contract->parties()->create(['organization_id' => $band->id, 'share' => 100, 'sort_order' => 0]);
            $contract->releases()->attach(\App\Models\Release::create(['title' => $product]));
            $contract->advances()->create(['date' => $date, 'description' => 'Vorschuss', 'amount' => 100]);
        };
        $make('Vertrag A', $this->band, 'Coroner', '2026-03-31');
        $make('Vertrag B', Organization::create(['type' => 'band', 'names' => ['Jürg Müller']]), 'Jarls', '2026-04-01');

        $search = fn (array $query) => $this->actingAs($this->user)->get('/admin/royalties/advances?' . http_build_query($query))->assertOk();
        $search(['q' => 'tar pond'])->assertSee('Vertrag A')->assertDontSee('Vertrag B');
        $search(['q' => 'JÜRG jarls'])->assertSee('Vertrag B')->assertDontSee('Vertrag A')->assertSee('Produkte: Jarls');
        $search(['q' => 'tar jarls'])->assertSee('Nichts gefunden');
        $search(['to' => '2026-03-31'])->assertSee('Vertrag A')->assertDontSee('Vertrag B')->assertSee('CHF 100.00');
        $search(['from' => '2026-04-01', 'to' => '2026-04-01'])->assertSee('Vertrag B')->assertDontSee('Vertrag A');
        $search(['q' => 'jarls', 'filter' => 'open'])->assertSee('Vertrag B')->assertSee('q=jarls', false);
        $search(['from' => 'unsinn'])->assertSee('Vertrag A')->assertSee('Vertrag B');
    }

    public function test_the_overview_keeps_an_account_per_contract(): void
    {
        $contract = Contract::create(['title' => 'Coroner', 'type' => 'label', 'status' => 'active', 'has_zession' => true, 'zession_amount' => 300, 'zession_currency' => 'CHF']);
        $contract->parties()->create(['organization_id' => $this->band->id, 'share' => 100, 'sort_order' => 0]);
        $contract->advances()->create(['date' => '2026-12-01', 'description' => 'Aus der Zession', 'amount' => 300, 'from_zession' => true]);
        $contract->advances()->create(['date' => '2026-12-05', 'description' => 'Mastering', 'amount' => 50]);
        $statement = $this->recoup($contract, 120);
        $this->recoup($contract, 999, RoyaltyStatement::DRAFT);
        Contract::create(['title' => 'Fremdwährung', 'type' => 'label', 'status' => 'active', 'has_zession' => true, 'zession_amount' => 80, 'zession_currency' => 'EUR']);
        Contract::create(['title' => 'Ohne alles', 'type' => 'label', 'status' => 'active']);

        $account = app(ContractAdvances::class)->accounts()->first();
        $this->assertSame([350.0, 120.0, 230.0], [$account->advanced, $account->recouped, $account->open]);
        $this->assertSame([300.0, 350.0, 230.0], $account->movements->pluck('balance')->all());

        $this->actingAs($this->user)->get('/admin/royalties/advances')->assertOk()
            ->assertSee('Tar Pond')->assertSee('01.12.2026')->assertSee('Aus der Zession')->assertSee('Mastering')
            ->assertSee('15.12.2027')->assertSee("/admin/royalties/statements/{$statement->id}", false)->assertSee('offen CHF 230.00')
            ->assertSee('Die Zession lautet auf EUR')->assertDontSee('Ohne alles')->assertDontSee('999.00');
        $this->actingAs($this->user)->get('/admin/royalties/advances?filter=open')->assertOk()->assertSee('Coroner')->assertDontSee('Fremdwährung');
        $this->actingAs($this->user)->get('/admin/royalties/advances?filter=settled')->assertOk()->assertSee('Keine in dieser Auswahl');
        $this->actingAs($this->user)->get("/admin/contracts/{$contract->id}")->assertOk()->assertSee('ändern');
    }
}
