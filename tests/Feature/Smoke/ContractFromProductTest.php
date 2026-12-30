<?php

namespace Tests\Feature\Smoke;

use App\Models\Contact;
use App\Models\ContractTemplate;
use App\Models\ContractType;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Release;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «Vertrag erstellen» on a product: its content is taken over, and parties and
 * splits line up, because the statements read a split by the parties' order.
 */
class ContractFromProductTest extends TestCase
{
    use RefreshDatabase;

    private Organization $label;
    private Organization $band;
    private Release $release;
    private Track $track;
    /** @var Contact[] */
    private array $members;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['label', 'publishing'] as $slug) {
            ContractType::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug), 'sort_order' => 1]);
        }
        $this->label = Organization::create(['type' => 'label', 'names' => ['The yelling light']]);
        $this->label->contacts()->attach(Contact::create(['first_name' => 'Lea', 'last_name' => 'Label']));
        $this->band = Organization::create(['type' => 'band', 'names' => ['Testband']]);
        foreach (['Anna', 'Beat', 'Cleo'] as $name) {
            $this->members[] = $member = Contact::create(['first_name' => $name, 'last_name' => 'Muster']);
            $this->band->contacts()->attach($member);
        }
        // The band is linked on the track only, as on most products
        $this->track = Track::create(['title' => 'Nebel', 'status' => 'released']);
        $this->track->organizations()->attach($this->band);
        $this->release = Release::create(['title' => 'Album', 'release_date' => '2027-01-15', 'territory' => ['CH', 'DE']]);
        $this->release->tracks()->attach($this->track, ['track_number' => 1, 'disc_number' => 1]);
        $this->release->projects()->attach(Project::create(['name' => 'Albumprojekt', 'status' => 'in_progress']));
        $this->actingAs(User::factory()->create());
    }

    private function template(array $attributes): ContractTemplate
    {
        return ContractTemplate::create($attributes + ['name' => 'Testvorlage', 'slug' => 'testvorlage', 'contract_type_slug' => 'label', 'language' => 'de']);
    }

    private function fitted(ContractTemplate $template): array
    {
        $data = $this->get("/admin/contract-templates/{$template->id}/data?release={$this->release->id}")->assertOk()->json();
        $this->assertEqualsWithDelta(100, array_sum(array_column($data['default_parties'], 'share')), 0.001);
        $this->assertCount(count($data['default_parties']), $data['rights_labels']);

        return $data;
    }

    public function test_the_product_page_links_to_the_prefilled_form(): void
    {
        $this->get("/admin/releases/{$this->release->id}")->assertOk()
            ->assertSee('Vertrag erstellen')->assertSee("contracts/create?release={$this->release->id}", false);

        $html = $this->get("/admin/contracts/create?release={$this->release->id}")->assertOk()->getContent();
        foreach (['value="Testband – Album"', 'value="2027-01-15"', 'Nebel', 'Albumprojekt', '"splits":[20,26.68,26.66,26.66]'] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }
        foreach ($this->members as $member) {
            $this->assertStringContainsString('"contact_id":"' . $member->id . '"', $html);
        }
    }

    public function test_the_template_split_is_divided_among_the_members(): void
    {
        $data = $this->fitted($this->template([
            'default_parties' => [['type' => 'organization', 'organization_id' => $this->label->id, 'contact_id' => null, 'share' => 40, 'role_label' => 'Das Label']],
            'rights_labels' => ['Label', 'Künstler'],
            'rights' => [
                ['label' => 'Streaming', 'mode' => 'split', 'splits' => [40, 60], 'category' => 'streaming'],
                ['label' => 'Aufführung', 'mode' => 'custom', 'custom_text' => 'gemäss SUISA'],
            ],
            'default_territory' => ['ALL'],
        ]));

        $this->assertEquals([40, 20, 20, 20], array_column($data['default_parties'], 'share'));
        $this->assertEquals([40, 20, 20, 20], $data['rights'][0]['splits']);
        $this->assertSame('gemäss SUISA', $data['rights'][1]['custom_text']);
        $this->assertSame('Das Label', $data['default_parties'][0]['role_label']);
        $this->assertSame((string) $this->label->contacts->first()->id, $data['default_parties'][0]['contact_id']);
        $this->assertSame(['Label', '', '', ''], $data['rights_labels']);
        $this->assertSame(['CH', 'DE'], $data['default_territory']);
    }

    /** The label's column may come second */
    public function test_columns_in_the_other_order_keep_their_owner(): void
    {
        $data = $this->fitted($this->template([
            'rights_labels' => ['Künstler', 'Label'],
            'rights' => [['label' => 'Streaming', 'mode' => 'split', 'splits' => [70, 30]]],
        ]));

        $this->assertSame((string) $this->label->id, $data['default_parties'][3]['organization_id']);
        $this->assertEquals([23.34, 23.33, 23.33, 30], $data['rights'][0]['splits']);
        $this->assertEquals([23.34, 23.33, 23.33, 30], array_column($data['default_parties'], 'share'));
    }

    public function test_a_publishing_template_takes_the_publisher_and_the_credited_authors(): void
    {
        $publisher = Organization::create(['type' => 'publishing', 'names' => ['Testverlag']]);
        $this->track->contacts()->attach($this->members[1], ['role' => 'composer']);
        $this->track->contacts()->attach($this->members[1], ['role' => 'lyricist']);
        $this->track->contacts()->attach($this->members[0], ['role' => 'producer']);

        $data = $this->fitted($this->template([
            'contract_type_slug' => 'publishing',
            'default_parties' => [['type' => 'organization', 'organization_id' => $publisher->id, 'contact_id' => null, 'share' => 15, 'role_label' => 'Verlag']],
        ]));

        $this->assertCount(2, $data['default_parties']);
        $this->assertSame((string) $publisher->id, $data['default_parties'][0]['organization_id']);
        $this->assertSame(['contact', (string) $this->members[1]->id, 'Urheberin oder Urheber'],
            [$data['default_parties'][1]['type'], $data['default_parties'][1]['contact_id'], $data['default_parties'][1]['role_label']]);
        $this->assertSame([], $data['rights']);
    }

    public function test_without_a_band_the_artist_slot_stays_open(): void
    {
        $this->track->organizations()->detach();
        $data = $this->fitted($this->template([]));

        $this->assertCount(2, $data['default_parties']);
        $this->assertSame('', $data['default_parties'][1]['organization_id']);
        $this->assertEquals([20, 80], $data['rights'][0]['splits']);
    }

    public function test_without_a_product_the_template_is_unchanged(): void
    {
        $template = $this->template(['default_parties' => [['type' => 'organization', 'organization_id' => $this->label->id, 'share' => 40]]]);
        $this->get("/admin/contract-templates/{$template->id}/data")->assertOk()->assertJsonCount(1, 'default_parties');
    }

    /** Templates saved with the old «Label-Standard» gave the artist 20 % and the label 80 % */
    public function test_templates_with_the_old_label_preset_are_corrected(): void
    {
        $old = [
            'rights_labels' => ['Künstler', 'Label'],
            'rights' => [
                ['label' => 'Streaming & Downloads', 'mode' => 'split', 'splits' => ['20', '80'], 'category' => 'streaming'],
                ['label' => 'Physische Verkäufe', 'mode' => 'split', 'split_a' => '15', 'split_b' => '85'],
                ['label' => 'Merchandising', 'mode' => 'split', 'splits' => [60, 40]],
                ['label' => 'Aufführungsrechte', 'mode' => 'custom', 'custom_text' => 'gemäss Verwertungsgesellschaft'],
            ],
        ];
        $label = ['type' => 'organization', 'organization_id' => $this->label->id, 'share' => 20];
        $band = ['type' => 'organization', 'organization_id' => $this->band->id, 'share' => 80];
        $open = $this->template($old);
        $labelFirst = $this->template(['slug' => 'b', 'default_parties' => [$label, $band]] + $old);
        $labelSecond = $this->template(['slug' => 'c', 'default_parties' => [$band, $label]] + $old);
        $ownValues = ['rights' => [['label' => 'Streaming & Downloads', 'mode' => 'split', 'splits' => [70, 30]]]] + $old;
        $changed = $this->template(['slug' => 'd'] + $ownValues);

        $migration = require database_path('migrations/2026_12_30_100000_correct_label_preset_in_contract_templates.php');
        $migration->up();
        $migration->up(); // a second run changes nothing

        foreach ([$open, $labelFirst] as $template) {
            $template->refresh();
            $this->assertSame(['Label', 'Künstler'], $template->rights_labels);
            $this->assertEquals([[20, 80], [20, 80], [40, 60]], array_column($template->rights, 'splits'));
            $this->assertSame('streaming', $template->rights[0]['category']);
            $this->assertStringContainsString('mechanische Rechte', $template->rights[3]['label']);
            $data = $this->fitted($template);
            $this->assertSame((string) $this->label->id, $data['default_parties'][0]['organization_id']);
            $this->assertEquals(20, $data['default_parties'][0]['share']);
            $this->assertEquals(20, $data['rights'][0]['splits'][0]);
        }
        $this->assertSame(['Künstler', 'Label'], $labelSecond->refresh()->rights_labels);
        $this->assertEquals([[80, 20], [80, 20], [60, 40]], array_column($labelSecond->rights, 'splits'));
        $this->assertEquals($ownValues['rights'], $changed->refresh()->rights);
    }
}
