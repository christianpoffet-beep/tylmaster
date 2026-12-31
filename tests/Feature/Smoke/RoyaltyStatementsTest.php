<?php

namespace Tests\Feature\Smoke;

use App\Models\Account;
use App\Models\Accounting;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\Organization;
use App\Models\Release;
use App\Models\RoyaltyImport;
use App\Models\RoyaltyLedgerEntry;
use App\Models\RoyaltyLine;
use App\Models\RoyaltyPayment;
use App\Models\RoyaltyStatement;
use App\Models\Track;
use App\Models\User;
use App\Services\Banking\BankImporter;
use App\Services\Royalties\RoyaltyPayments;
use App\Services\Royalties\RoyaltySettings;
use App\Services\Royalties\RoyaltyStatementBooker;
use App\Services\Royalties\RoyaltyStatementException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * A statement over 2023-2025, made-up figures: Rebeat paid CHF 92 for usage
 * of EUR 100 (factor 0.92).
 *   Track A, own label, contract 20/80 with an advance of CHF 5: 60 EUR
 *   Track B, label Zentrum, no contract (100% to the label):    20 EUR
 *   Track C, own label, no contract (stays, reported):          10 EUR
 *   a line without track (stays, reported):                     10 EUR
 */
class RoyaltyStatementsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Organization $own;
    private Organization $band;
    private Organization $zentrum;
    private Accounting $accounting;
    /** @var array<string, Account> */
    private array $accounts = [];
    private Contract $contract;
    private array $files = [];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('documents');
        $this->user = User::factory()->create();
        $this->own = Organization::create(['type' => 'label', 'names' => ['The yelling light']]);
        $this->band = Organization::create(['type' => 'band', 'names' => ['Tar Pond']]);
        $this->zentrum = Organization::create(['type' => 'label', 'names' => ['Zentrum']]);
        RoyaltySettings::setOwnOrganizations([$this->own->id]);

        $this->accounting = Accounting::create(['accountable_type' => Organization::class, 'accountable_id' => $this->own->id,
            'name' => 'TYL 2026', 'currency' => 'CHF', 'period_start' => '2026-01-01', 'period_end' => '2026-12-31']);
        foreach ([['1003', 'Bank', 'asset'], ['2001', 'Kreditoren', 'liability'], ['3004', 'Kostenbeteiligungen Künstler:innen', 'income'],
                  ['3302', 'Rebeat - Streaming & Download', 'income'], ['6501', 'Streaming & Download', 'expense'],
                  ['6510', 'Anteil Label Zentrum', 'expense']] as [$number, $name, $type]) {
            $this->accounts[$number] = $this->accounting->accounts()->create(['number' => $number, 'name' => $name, 'type' => $type]);
        }

        $import = RoyaltyImport::create(['source' => 'rebeat', 'file_name' => 'export.csv', 'completed_at' => now(), 'confirmed_at' => now()]);
        $line = fn (?Track $track, float $eur, string $month = '2024-03-01') => RoyaltyLine::create([
            'royalty_import_id' => $import->id, 'source' => 'rebeat', 'external_id' => uniqid('', true), 'track_id' => $track?->id,
            'period' => $month, 'quantity' => 100, 'amount_gross' => $eur / 0.85, 'amount' => $eur,
        ]);

        $releaseA = Release::create(['title' => 'Coroner']);
        $releaseA->organizations()->attach([$this->band->id, $this->own->id]);
        $trackA = Track::create(['title' => 'Fog', 'status' => 'released']);
        $releaseA->tracks()->attach($trackA, ['track_number' => 1, 'disc_number' => 1]);
        $this->contract = Contract::create(['title' => 'Tar Pond – Coroner', 'type' => 'label', 'status' => 'active', 'start_date' => '2021-01-01',
            'rights' => [['label' => 'Streaming & Downloads', 'mode' => 'split', 'splits' => [20, 80], 'category' => 'streaming']]]);
        $this->contract->parties()->create(['organization_id' => $this->own->id, 'share' => 20, 'sort_order' => 0]);
        $this->contract->parties()->create(['organization_id' => $this->band->id, 'share' => 80, 'sort_order' => 1]);
        $this->contract->releases()->attach($releaseA);
        $this->contract->advances()->create(['date' => '2023-02-01', 'description' => 'Mastering', 'amount' => 5]);

        $releaseB = Release::create(['title' => 'Domi I']);
        $releaseB->organizations()->attach($this->zentrum);
        $trackB = Track::create(['title' => 'Domi', 'status' => 'released']);
        $releaseB->tracks()->attach($trackB, ['track_number' => 1, 'disc_number' => 1]);

        $trackC = Track::create(['title' => 'Ohne Vertrag', 'status' => 'released']);
        $trackC->organizations()->attach($this->own);

        $line($trackA, 40);
        $line($trackA, 20, '2025-11-01');
        $line($trackB, 20);
        $line($trackC, 10);
        $line(null, 10);
        $line($trackA, 99, '2026-01-01'); // after the period: next statement

        RoyaltyPayment::create(['paid_at' => '2024-05-02', 'amount' => 46, 'amount_foreign' => 50, 'origin' => 'manual', 'fingerprint' => 'a']);
        RoyaltyPayment::create(['paid_at' => '2025-09-30', 'amount' => 46, 'amount_foreign' => 50, 'origin' => 'manual', 'fingerprint' => 'b']);
        RoyaltyPayment::create(['paid_at' => '2026-01-31', 'amount' => 70, 'origin' => 'manual', 'fingerprint' => 'c']); // 2026: not now
    }

    protected function tearDown(): void
    {
        foreach ($this->files as $file) @unlink($file);
        parent::tearDown();
    }

    private function statement(array $attributes = []): RoyaltyStatement
    {
        return RoyaltyStatement::create($attributes + [
            'title' => 'Abrechnung 2023–2025', 'statement_date' => '2026-12-15', 'period_from' => '2023-01-01', 'period_to' => '2025-12-31',
            'accounting_id' => $this->accounting->id, 'pre_booked' => 10,
            'accounts' => RoyaltyStatementBooker::defaultAccounts($this->accounting),
        ]);
    }

    private function bookings(): array
    {
        return Booking::with(['debitAccount', 'creditAccount'])->orderBy('id')->get()
            ->map(fn ($b) => [$b->debitAccount->number, $b->creditAccount->number, (float) $b->amount])->all();
    }

    public function test_the_draft_distributes_the_payments_by_usage_and_contract(): void
    {
        $result = app(\App\Services\Royalties\RoyaltyStatementCalculator::class)->calculate($this->statement());

        $this->assertSame([92.0, 100.0], [$result['pot'], round($result['usage'], 2)]);
        $this->assertEqualsWithDelta(0.92, $result['factor'], 0.000001);

        $parties = RoyaltyStatementBooker::parties($result['items'])
            ->mapWithKeys(fn ($p) => [$p->role . ':' . $p->name => [round($p->share, 2), round($p->recouped, 2), $p->credit]])->all();
        $this->assertSame([
            'artist:Tar Pond' => [44.16, 5.0, 39.16],           // 80% of 55.20, less the advance
            'label:Zentrum' => [18.4, 0.0, 18.4],               // no contract: 100% to the label
            'own:The yelling light' => [11.04, 0.0, 11.04],     // 20% stays
            'none:ohne Vertrag / ohne Track' => [18.4, 0.0, 18.4], // track C and the line without track
        ], $parties);

        $this->assertStringContainsString('Ohne Vertrag', implode(' ', $result['warnings']));
        $this->assertStringContainsString('ohne Track', implode(' ', $result['warnings']));
    }

    public function test_a_publishing_contract_never_splits_the_recordings(): void
    {
        // About the works, even with a row that reads like streaming - on a track with a label deal and on one without
        $publishing = Contract::create(['title' => 'Verlagsvertrag', 'type' => 'publishing', 'status' => 'active', 'start_date' => '2022-01-01',
            'rights' => [['label' => 'Digitale Rechte', 'mode' => 'split', 'splits' => [15, 85]]]]);
        $publishing->parties()->create(['organization_id' => $this->zentrum->id, 'share' => 15, 'sort_order' => 0]);
        $publishing->parties()->create(['organization_id' => $this->band->id, 'share' => 85, 'sort_order' => 1]);
        $publishing->tracks()->attach(Track::whereIn('title', ['Fog', 'Ohne Vertrag'])->pluck('id'));

        $result = app(\App\Services\Royalties\RoyaltyStatementCalculator::class)->calculate($this->statement());
        $parties = RoyaltyStatementBooker::parties($result['items'])
            ->mapWithKeys(fn ($p) => [$p->role . ':' . $p->name => [round($p->share, 2), round($p->recouped, 2), $p->credit]])->all();
        $this->assertSame([
            'artist:Tar Pond' => [44.16, 5.0, 39.16],
            'label:Zentrum' => [18.4, 0.0, 18.4],
            'own:The yelling light' => [11.04, 0.0, 11.04],
            'none:ohne Vertrag / ohne Track' => [18.4, 0.0, 18.4],
        ], $parties, 'As without the publishing contract');

        $this->actingAs($this->user)->get('/admin/royalties/contracts')->assertOk()
            ->assertDontSee('15 % Zentrum')->assertSee('Vertrag fehlt');
    }

    public function test_usage_missing_for_the_payouts_is_pointed_out(): void
    {
        $calculator = app(\App\Services\Royalties\RoyaltyStatementCalculator::class);
        $this->assertStringNotContainsString('Nutzungsdaten des ganzen Zeitraums', implode(' ', $calculator->calculate($this->statement())['warnings']));

        // Paid for far more than the usage read in: 1 EUR would be worth CHF 5.52
        RoyaltyPayment::create(['paid_at' => '2025-03-01', 'amount' => 460, 'amount_foreign' => 500, 'origin' => 'manual', 'fingerprint' => 'd']);
        $warnings = implode(' ', $calculator->calculate($this->statement(['title' => 'B']))['warnings']);
        $this->assertStringContainsString('1 EUR Nutzung ergibt hier CHF 5.5200, die Bank hat die Rebeat-Zahlungen aber zu CHF 0.9200 umgerechnet', $warnings);
        $this->assertStringContainsString('Rebeat hat im Zeitraum EUR 600.00 ausbezahlt, eingelesen ist Nutzung von EUR 100.00', $warnings);
    }

    public function test_finalizing_books_credits_and_marks_and_undo_takes_it_back(): void
    {
        $statement = app(RoyaltyStatementBooker::class)->finalize($this->statement());

        $this->assertTrue($statement->is_final);
        $this->assertSame([
            ['6501', '2001', 29.16], // 39.16 for the artists, less 10 booked flat before
            ['6501', '3004', 5.0],   // the recouped advance
            ['6510', '2001', 18.4],  // Zentrum, on its own account
        ], $this->bookings());

        $balances = RoyaltyLedgerEntry::with('organization')->get()->mapWithKeys(fn ($e) => [$e->party_name => (float) $e->amount])->all();
        $this->assertSame(['Tar Pond' => 39.16, 'Zentrum' => 18.4], $balances);
        $this->assertSame(5, RoyaltyLine::where('royalty_statement_id', $statement->id)->count(), 'All lines of the period, also those staying');
        $this->assertSame(2, RoyaltyPayment::where('royalty_statement_id', $statement->id)->count());
        $this->assertSame(0.0, \App\Services\Royalties\RoyaltyStatementCalculator::openAdvances($this->contract, now()), 'The advance is recouped');

        // A second statement over the same period finds nothing left
        try {
            app(RoyaltyStatementBooker::class)->finalize($this->statement(['title' => 'Nochmals']));
            $this->fail('Nothing is left to distribute');
        } catch (RoyaltyStatementException $e) {
            $this->assertStringContainsString('nichts zu verteilen', $e->getMessage());
        }

        app(RoyaltyStatementBooker::class)->undo($statement->fresh());
        $this->assertSame([[], 0, 0, 0], [$this->bookings(), RoyaltyLedgerEntry::count(),
            RoyaltyLine::whereNotNull('royalty_statement_id')->count(), RoyaltyPayment::whereNotNull('royalty_statement_id')->count()]);
        $this->assertSame(5.0, \App\Services\Royalties\RoyaltyStatementCalculator::openAdvances($this->contract, now()));
    }

    public function test_a_statement_books_only_into_an_open_accounting_of_its_date(): void
    {
        $this->accounting->update(['status' => 'closed']);
        try {
            app(RoyaltyStatementBooker::class)->finalize($this->statement());
            $this->fail('A closed accounting takes no bookings');
        } catch (RoyaltyStatementException $e) {
            $this->assertStringContainsString('abgeschlossen', $e->getMessage());
        }

        $this->accounting->update(['status' => 'open']);
        $this->expectException(RoyaltyStatementException::class);
        app(RoyaltyStatementBooker::class)->finalize($this->statement(['statement_date' => '2027-01-15']));
    }

    public function test_the_pages_create_finalize_and_undo_a_statement(): void
    {
        $this->actingAs($this->user)->get('/admin/royalties/statements')->assertOk()
            ->assertSee('Neue Abrechnung')->assertSee('value="2026-12-15"', false);

        $this->actingAs($this->user)->post('/admin/royalties/statements', [
            'title' => 'Abrechnung 2023–2025', 'statement_date' => '2026-12-15', 'period_from' => '2023-01-01', 'period_to' => '2025-12-31',
            'accounting_id' => $this->accounting->id, 'pre_booked' => '10',
        ])->assertRedirect();
        $statement = RoyaltyStatement::sole();

        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}")->assertOk()
            ->assertSee('Entwurf')->assertSee('CHF 92.00')->assertSee('Tar Pond')->assertSee('Gutschrift CHF 39.16')
            ->assertSee('ohne gültigen Vertrag')->assertSee('6510 Anteil Label Zentrum')->assertSee('Diese Buchungen entstehen beim Abschliessen');

        $this->actingAs($this->user)->post("/admin/royalties/statements/{$statement->id}/finalize")->assertSessionHas('success');
        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}")->assertOk()
            ->assertSee('abgeschlossen')->assertSee('Rückgängig machen')->assertSee('Gutschrift CHF 39.16');

        $this->actingAs($this->user)->post("/admin/royalties/statements/{$statement->id}/undo")->assertSessionHas('success');
        $this->assertSame(RoyaltyStatement::DRAFT, $statement->fresh()->status);

        $this->actingAs($this->user)->delete("/admin/royalties/statements/{$statement->id}")->assertRedirect('/admin/royalties/statements');
        $this->assertSame(0, RoyaltyStatement::count());
    }

    public function test_each_party_gets_its_statement_as_pdf(): void
    {
        $statement = $this->statement();
        $document = app(\App\Services\Royalties\RoyaltyStatementDocument::class);

        ['result' => $result, 'parties' => $parties] = $document->prepare($statement);
        $this->assertSame(['org-' . $this->band->id, 'org-' . $this->zentrum->id], $parties->pluck('key')->all(), 'Only the credited ones');

        // An earlier credit counts into the balance; the sender's address is where to ask
        RoyaltyLedgerEntry::create(['organization_id' => $this->band->id, 'entry_date' => '2025-12-15', 'type' => 'credit', 'amount' => 70, 'description' => 'Früher']);
        $this->own->update(['email' => 'info@label.test', 'phone' => '+41 44 000 00 00']);
        $html = view('admin.royalties.pdf', $document->data($statement, $parties->first(), $result))->render();
        foreach (['ENTWURF', 'Tar Pond', 'Tar Pond – Coroner', '80 %', '55.20', '44.16',
                  'Verrechnung Vorschüsse und Kosten gemäss Vertrag (danach noch offen: CHF 0.00)', '– 5.00',
                  'CHF 70.00', 'CHF 39.16', 'CHF 109.16', 'Wir überweisen Dir den Saldo',
                  'Fragen zur Abrechnung beantworten wir gerne: info@label.test</p>',
                  'kann The yelling light für Streaming &amp; Downloads bei Drittanbietern CHF 92.00 abrechnen'] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }
        $this->assertStringNotContainsString('+41 44 000 00 00', $html, 'Questions by e-mail only');
        $this->assertStringNotContainsString('Rebeat', view('admin.royalties.pdf', $document->data($statement, $parties->first(), $result, true))->render());

        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}/pdf/org-{$this->band->id}")
            ->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}/pdf/org-99999")->assertNotFound();

        // The page packs the ZIP itself, from one address per file of each party
        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}")->assertOk()
            ->assertSee('Alle herunterladen (ZIP)')->assertSee('Einfaches PDF')->assertSee('CSV-Liste')
            ->assertSee('Abrechnungen_2023-2025_ENTWURF.zip')
            ->assertSee("org-{$this->zentrum->id}?details=1", false);
        $this->assertStringContainsString('filename=Abrechnung_2023-2025_tar-pond_ENTWURF.pdf', str_replace('"', '', $this->actingAs($this->user)
            ->get("/admin/royalties/statements/{$statement->id}/pdf/org-{$this->band->id}")->headers->get('Content-Disposition')));
    }

    public function test_an_advance_dated_after_the_statement_is_pointed_out(): void
    {
        $this->contract->advances()->create(['date' => '2026-12-30', 'description' => 'Pressung', 'amount' => 12]);
        $other = Contract::create(['title' => 'Nicht abgerechnet', 'type' => 'label', 'status' => 'active']);
        $other->advances()->create(['date' => '2026-12-30', 'description' => 'Anderswo', 'amount' => 7]);
        $statement = $this->statement();
        $warning = 'Vorschuss «Pressung» (CHF 12.00, Vertrag Tar Pond – Coroner) vom 30.12.2026 liegt nach dem Datum der Abrechnung (15.12.2026) und wird nicht verrechnet.';

        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}")->assertOk()
            ->assertSee($warning)->assertDontSee('Mastering')->assertDontSee('Anderswo');

        // Dated later, the statement recoups both and says nothing
        $statement->update(['statement_date' => '2026-12-31']);
        $result = app(\App\Services\Royalties\RoyaltyStatementCalculator::class)->calculate($statement->fresh());
        $this->assertStringNotContainsString('Vorschuss', implode(' ', $result['warnings']));
        $this->assertEqualsWithDelta(17, $result['items']->sum('recouped'), 0.001);
    }

    /** The one-time migration: zessions of active contracts are recouped like any advance */
    public function test_zessions_of_active_contracts_become_advances_once(): void
    {
        $this->contract->advances()->delete();
        $this->contract->update(['has_zession' => true, 'zession_amount' => 12.5, 'zession_currency' => 'CHF']);
        $make = fn (array $data) => Contract::create($data + ['title' => 'X', 'type' => 'label', 'status' => 'active',
            'has_zession' => true, 'zession_amount' => 300, 'zession_currency' => 'CHF']);
        $recorded = $make([]);
        $recorded->advances()->create(['date' => '2024-05-01', 'description' => 'Schon erfasst', 'amount' => 300]);
        $make(['status' => 'draft']);
        $make(['zession_currency' => 'EUR']);
        $make(['has_zession' => false]);
        $make(['zession_amount' => null]);

        $migration = require database_path('migrations/2026_12_30_200000_record_contract_zessions_as_advances.php');
        $migration->up();
        $migration->up(); // again: nothing twice

        $this->assertSame(2, \App\Models\ContractAdvance::count(), 'The new one and the one recorded before');
        $advance = $this->contract->advances()->sole();
        $this->assertSame(['2026-12-01', 12.5, 'CHF'], [$advance->date->toDateString(), (float) $advance->amount, $advance->currency]);

        $result = app(\App\Services\Royalties\RoyaltyStatementCalculator::class)->calculate($this->statement());
        $this->assertEqualsWithDelta(12.5, $result['items']->sum('recouped'), 0.001);
    }

    /** The bank rate on the cover, without fee and distribution - the same for the draft and the final statement */
    public function test_the_pdf_names_the_exchange_rate_only(): void
    {
        $statement = $this->statement();
        $document = app(\App\Services\Royalties\RoyaltyStatementDocument::class);
        $text = function () use (&$statement, $document) {
            ['result' => $result, 'parties' => $parties] = $document->prepare($statement);

            return preg_replace('/\s+/', ' ', view('admin.royalties.pdf', $document->data($statement, $parties->first(), $result))->render());
        };

        $draft = $text();
        app(\App\Services\Royalties\RoyaltyStatementBooker::class)->finalize($statement);
        $statement = $statement->fresh();
        foreach ([$draft, $text()] as $html) {
            $this->assertStringContainsString('EUR 100.00 ausbezahlt', $html);
            $this->assertStringContainsString('im Durchschnitt zu 0.9200', $html);
            foreach (['So wird der Erlös berechnet', 'Gebühren:', 'behält der Vertrieb', 'Verteilung:', 'pro EUR Nutzung'] as $removed) {
                $this->assertStringNotContainsString($removed, $html);
            }
        }

        // A payout without its EUR: no rate is claimed
        app(\App\Services\Royalties\RoyaltyStatementBooker::class)->undo($statement);
        $statement = $statement->fresh();
        RoyaltyPayment::create(['paid_at' => '2023-02-01', 'amount' => 9.2, 'origin' => 'manual', 'fingerprint' => 'x']);
        $this->assertStringNotContainsString('Wechselkurs', $text());
    }

    /** «Vertrag erstellen» lists a band once per member: one credit, its usage once, its share in full */
    public function test_a_band_with_several_members_in_the_contract_counts_once(): void
    {
        $this->contract->parties()->where('organization_id', $this->band->id)->delete();
        foreach (['Anna', 'Beat', 'Cleo'] as $i => $name) {
            $member = \App\Models\Contact::create(['first_name' => $name, 'last_name' => 'Muster']);
            $this->contract->parties()->create(['organization_id' => $this->band->id, 'contact_id' => $member->id, 'share' => 26.67, 'sort_order' => $i + 1]);
        }
        $this->contract->update(['rights' => [['label' => 'Streaming & Downloads', 'mode' => 'split', 'splits' => [20, 26.68, 26.66, 26.66], 'category' => 'streaming']]]);

        $statement = $this->statement();
        $document = app(\App\Services\Royalties\RoyaltyStatementDocument::class);
        foreach ([false, true] as $final) {
            if ($final) app(RoyaltyStatementBooker::class)->finalize($statement);
            ['result' => $result, 'parties' => $parties] = $document->prepare($statement->refresh());
            $band = $parties->firstWhere('key', "org-{$this->band->id}");
            $this->assertCount(1, $band->items);
            $item = $band->items->first();
            $this->assertSame(200, $item->quantity);
            $this->assertEqualsWithDelta(60, $item->usage_amount, 0.001);
            $this->assertEqualsWithDelta(55.2, $item->base_amount, 0.001);
            $this->assertEqualsWithDelta(80, $item->percent, 0.001);
            $this->assertEqualsWithDelta(44.16, $band->share, 0.001);
            $this->assertEquals(39.16, $band->credit);

            $first = str_getcsv(explode("\n", $document->csv($statement, $band, $result))[1], ';', '"', '');
            $this->assertSame(['80', '29.440000'], [$first[11], $first[12]]);
        }
        $this->assertEquals(39.16, (float) RoyaltyLedgerEntry::where('organization_id', $this->band->id)->sum('amount'));
    }

    public function test_the_details_show_where_the_share_comes_from(): void
    {
        $track = Track::where('title', 'Fog')->first();
        [$march, $november] = RoyaltyLine::where('track_id', $track->id)->where('period', '<', '2026-01-01')->orderBy('period')->get()->all();
        $march->update(['country' => 'SWITZERLAND', 'portal' => 'Spotify', 'stream_type' => 'FAM6', 'sales_type' => 'Stream', 'sales_date' => '2024-03-31', 'artist' => '=Tar Pond']);
        $november->update(['country' => 'GERMANY', 'portal' => 'YouTube', 'sales_type' => 'Stream', 'sales_category' => 'Video']);
        // From November 2025 an amendment gives the band 50 %
        $this->contract->update(['end_date' => '2025-10-31']);
        $amendment = Contract::create(['title' => 'Nachtrag', 'type' => 'label', 'status' => 'active', 'start_date' => '2025-11-01',
            'rights' => [['label' => 'Streaming & Downloads', 'mode' => 'split', 'splits' => [50, 50], 'category' => 'streaming']]]);
        $amendment->parties()->create(['organization_id' => $this->own->id, 'share' => 50, 'sort_order' => 0]);
        $amendment->parties()->create(['organization_id' => $this->band->id, 'share' => 50, 'sort_order' => 1]);
        $amendment->releases()->attach($track->releases->first());

        $statement = $this->statement();
        $document = app(\App\Services\Royalties\RoyaltyStatementDocument::class);
        $rows = fn ($details, $key) => $details[$key]->mapWithKeys(fn ($r) => [$r->name => round($r->amount, 2)])->all();

        // A draft and the final statement tell the same: 40 EUR * 0.92 * 80 % and 20 EUR * 0.92 * 50 %
        foreach ([false, true] as $final) {
            if ($final) app(RoyaltyStatementBooker::class)->finalize($statement);
            ['result' => $result, 'parties' => $parties] = $document->prepare($statement->refresh());
            $band = $parties->firstWhere('key', "org-{$this->band->id}");
            $data = $document->data($statement, $band, $result, true);
            $this->assertEquals(['03.2024' => 29.44, '11.2025' => 9.2], $rows($data['details'], 'month'));
            $this->assertEquals(['Spotify · FAM6' => 29.44, 'YouTube · ohne Angabe' => 9.2], $rows($data['details'], 'subscription'));
            $this->assertEquals(['Switzerland' => 29.44, 'Germany' => 9.2], $rows($data['details'], 'country'));
            $this->assertEquals(['Streams' => 29.44, 'Videos' => 9.2], $rows($data['details'], 'kind'));
            foreach ($data['details'] as $breakdown) {
                $this->assertEqualsWithDelta($band->share, $breakdown->sum('amount'), 0.0001);
            }

            $lines = array_map(fn ($l) => str_getcsv($l, ';', '"', ''), explode("\n", trim(substr($document->csv($statement, $band, $result), 3))));
            $this->assertCount(3, $lines);
            $this->assertSame(['31.03.2024', "'=Tar Pond", 'Fog', '', 'Switzerland', 'Spotify', 'FAM6', 'Streams', '100',
                '40.000000', '36.800000', '80', '29.440000'], array_slice($lines[1], 0, 13));
            $this->assertSame(['30.11.2025', '50', '9.200000'], [$lines[2][0], $lines[2][11], $lines[2][12]]);
        }

        // The cover has the totals only, the details follow on request
        $this->assertStringNotContainsString('Fog', view('admin.royalties.pdf', $document->data($statement, $band, $result))->render());
        $html = view('admin.royalties.pdf', $data)->render();
        foreach (['Details zur Nutzung', 'Fog', 'Nach Land', 'Switzerland', 'Spotify · FAM6'] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }

        $url = "/admin/royalties/statements/{$statement->id}";
        $this->actingAs($this->user)->get("{$url}/pdf/org-{$this->band->id}?details=1")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get("{$url}/csv/org-{$this->band->id}")->assertOk()->assertDownload('Abrechnung_2023-2025_tar-pond_Details.csv');
        $this->get("{$url}/csv/org-99999")->assertNotFound();
        $this->get($url)->assertOk()->assertSee('Details')->assertSee("/csv/org-{$this->band->id}", false);
        // Contract dates changed afterwards: no wrong details, the cover still works
        $amendment->update(['start_date' => '2025-12-01']);
        $this->get("{$url}/csv/org-{$this->band->id}")->assertRedirect($url)->assertSessionHas('error');
        $this->getJson("{$url}/csv/org-{$this->band->id}")->assertStatus(422)->assertJsonStructure(['message']);
        $this->get("{$url}/pdf/org-{$this->band->id}")->assertOk();
    }

    /** Far below a Rappen: shown with six decimals and counted, also once the statement is final (which keeps four) */
    public function test_the_details_show_tiny_amounts_with_six_decimals(): void
    {
        $line = RoyaltyLine::whereNotNull('track_id')->where('track_id', \App\Models\Track::where('title', 'Fog')->value('id'))->orderBy('period')->first();
        RoyaltyLine::where('track_id', $line->track_id)->whereKeyNot($line->id)->delete();
        $line->update(['amount' => 0.000049, 'portal' => 'Wimp']);

        $statement = $this->statement();
        $document = app(\App\Services\Royalties\RoyaltyStatementDocument::class);
        $seen = [];
        foreach ([false, true] as $final) {
            if ($final) app(RoyaltyStatementBooker::class)->finalize($statement);
            ['result' => $result, 'parties' => $parties] = $document->prepare($statement->refresh());
            $band = $parties->firstWhere('key', "org-{$this->band->id}");
            $expected = number_format(0.000049 * $result['factor'] * 0.8, 6, '.', '');
            $this->assertGreaterThan(0, (float) $expected);

            $data = $document->data($statement, $band, $result, true);
            $this->assertSame($expected, number_format($data['details']['portal']->firstWhere('name', 'Tidal')->amount, 6, '.', ''));
            $html = view('admin.royalties.pdf', $data)->render();
            $this->assertGreaterThanOrEqual(2, substr_count($html, ">{$expected}<"), 'With its track and its service');
            $this->assertStringContainsString('Warum ist ein Stream nicht überall gleich viel wert?', $html);
            $this->assertStringNotContainsString('Wimp', $html, 'Tidal by its name of today');
            $this->assertEqualsWithDelta($band->items->sum('amount'), $band->share, 0.0000001);
            $seen[] = substr($html, strpos($html, 'Details zur Nutzung</h1>'));
        }
        $this->assertSame($seen[0], $seen[1], 'Draft and final statement show the same');
    }

    public function test_the_details_go_out_by_mail_on_request(): void
    {
        config(['services.brevo.api_key' => 'test-key']);
        \Illuminate\Support\Facades\Http::fake(['api.brevo.com/*' => \Illuminate\Support\Facades\Http::response(['messageId' => '<m1>'], 201)]);
        $statement = $this->statement();
        $url = "/admin/royalties/statements/{$statement->id}/mail";
        $data = ['subject' => 'x', 'body' => 'y', 'send' => ["org-{$this->band->id}" => '1'], 'test' => '1', 'test_address' => 'ich@example.test'];

        // Details and CSV each on their own; the page asks for JSON, one party at a time
        $details = 'Abrechnung_2023-2025_tar-pond_Details_ENTWURF.pdf';
        $csv = 'Abrechnung_2023-2025_tar-pond_Details_ENTWURF.zip';
        foreach ([[['detailed' => '1'], [$details]], [['detailed' => '1', 'csv' => '1'], [$details, $csv]],
                  [['csv' => '1'], ['Abrechnung_2023-2025_tar-pond_ENTWURF.pdf', $csv]]] as [$options, $names]) {
            $this->actingAs($this->user)->postJson($url, $data + $options)->assertOk()->assertExactJson(['sent' => 1, 'failed' => 0, 'errors' => []]);
            \Illuminate\Support\Facades\Http::assertSent(fn ($request) => array_column($request['attachment'], 'name') === $names);
        }
        $this->postJson($url, ['test' => null] + $data)->assertStatus(422)->assertJsonFragment(['message' => 'Ein Entwurf geht nur als Probe hinaus. Zuerst die Abrechnung abschliessen.']);
    }

    public function test_the_statements_go_out_by_mail_with_their_pdf(): void
    {
        config(['services.brevo.api_key' => 'test-key']);
        \Illuminate\Support\Facades\Http::fake(['api.brevo.com/*' => \Illuminate\Support\Facades\Http::response(['messageId' => '<m1>'], 201)]);
        $this->band->update(['email' => 'band@example.test']);
        $statement = $this->statement();
        $mailer = app(\App\Services\Royalties\RoyaltyStatementMailer::class);
        $template = $mailer->template();

        // A draft: only as a test, to one address
        try {
            $mailer->send($statement, ["org-{$this->band->id}" => 'band@example.test'], $template['subject'], $template['body']);
            $this->fail('A draft does not go to the parties');
        } catch (RoyaltyStatementException $e) {
            $this->assertStringContainsString('nur als Probe', $e->getMessage());
        }
        $this->assertSame(['sent' => 1, 'failed' => 0, 'errors' => []],
            $mailer->send($statement, ["org-{$this->band->id}" => 'band@example.test'], $template['subject'], $template['body'], 'ich@example.test'));
        \Illuminate\Support\Facades\Http::assertSent(fn ($request) => $request['to'][0]['email'] === 'ich@example.test'
            && $request['subject'] === '[Probe für Tar Pond] Deine Abrechnung 2023–2025'
            && $request['attachment'][0]['name'] === 'Abrechnung_2023-2025_tar-pond_ENTWURF.pdf'
            && str_starts_with(base64_decode($request['attachment'][0]['content']), '%PDF'));

        // Final: to the band, its figures in the text
        app(RoyaltyStatementBooker::class)->finalize($statement);
        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}")->assertOk()
            ->assertSee('Per E-Mail versenden')->assertSee('value="band@example.test"', false);

        $this->actingAs($this->user)->post("/admin/royalties/statements/{$statement->id}/mail", [
            'subject' => $template['subject'], 'body' => $template['body'],
            'send' => ["org-{$this->band->id}" => '1', "org-{$this->zentrum->id}" => '1'],
            'email' => ["org-{$this->band->id}" => 'band@example.test', "org-{$this->zentrum->id}" => ''],
        ])->assertSessionHas('error'); // Zentrum has no address: reported, the band still gets it

        \Illuminate\Support\Facades\Http::assertSent(fn ($request) => $request['to'][0]['email'] === 'band@example.test'
            && $request['subject'] === 'Deine Abrechnung 2023–2025'
            && str_contains($request['htmlContent'], 'Deine Gutschrift beträgt CHF 39.16, Dein Saldo neu CHF 39.16')
            && $request['attachment'][0]['name'] === 'Abrechnung_2023-2025_tar-pond.pdf');
        $this->assertSame(['test', 'sent'], \App\Models\RoyaltyStatementMail::orderBy('id')->pluck('status')->all());
        $this->actingAs($this->user)->get("/admin/royalties/statements/{$statement->id}")->assertSee('1 von 2 versendet');
    }

    public function test_rebeat_payouts_come_from_bank_statements_once(): void
    {
        $csv = implode("\r\n", [
            'IBAN;Booked At;Text;Credit/Debit Amount;Balance;Valuta Date',
            'CH00;2024-03-08 00:00:00.0;Gutschrift (SEPA) von REBEAT Digital GmbH EUR 80.75, Umrechnungskurs 0.9424;76.1;1076.1;2024-03-08 00:00:00.0',
            'CH00;2024-04-01 00:00:00.0;Gutschrift Jemand;20;1096.1;2024-04-01 00:00:00.0',
        ]) . "\r\n";
        $path = $this->files[] = tempnam(sys_get_temp_dir(), 'konto') . '.csv';
        file_put_contents($path, $csv);

        $this->assertSame(['new' => 1, 'found' => 1], app(RoyaltyPayments::class)->collectFromFile($path));
        $this->assertSame(['new' => 0, 'found' => 1], app(RoyaltyPayments::class)->collectFromFile($path), 'The same file again adds nothing');

        $payment = RoyaltyPayment::whereDate('paid_at', '2024-03-08')->sole();
        $this->assertSame([76.1, 80.75, 0.9424, 'file'], [(float) $payment->amount, (float) $payment->amount_foreign, (float) $payment->rate, $payment->origin]);

        // The page: upload, list, a payout from a bank import of an accounting
        $this->actingAs($this->user)->post('/admin/royalties/payments/upload', [
            'files' => [UploadedFile::fake()->createWithContent('Konto_2024.csv', $csv)],
        ])->assertSessionHas('success', '1 Rebeat-Zahlungen gefunden, davon 0 neu.');

        app(BankImporter::class)->import($this->accounting, $this->accounts['1003'], UploadedFile::fake()->createWithContent('Konto_2026.csv', implode("\r\n", [
            'IBAN;Booked At;Text;Credit/Debit Amount;Balance;Valuta Date',
            'CH00;2026-01-30 00:00:00.0;Gutschrift REBEAT Digital GmbH EUR 60.00, Umrechnungskurs 0.93;55.8;1055.8;2026-01-30 00:00:00.0',
        ]) . "\r\n"));
        $this->actingAs($this->user)->get('/admin/royalties/payments')->assertOk()
            ->assertSee('1 neue Zahlung(en) aus dem Bankimport')->assertSee('80.75')->assertSee('55.80');
        $this->assertNotNull(RoyaltyPayment::whereDate('paid_at', '2026-01-30')->value('bank_transaction_id'));
    }
}
