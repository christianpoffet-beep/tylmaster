<?php

namespace Tests\Feature\Smoke;

use App\Models\Campaign;
use App\Models\CampaignTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The HTML editor with live preview appears in all four forms, and the mail
 * HTML survives the trip through form and database unchanged.
 */
class EmailEditorTest extends TestCase
{
    use RefreshDatabase;

    private const BODY = '<!DOCTYPE html><html><body><!-- Intro --><p style="color:#999;">Hey {name} &amp; Band</p></body></html>';

    public function test_all_forms_show_the_editor(): void
    {
        $this->actingAs(User::factory()->create());

        $campaign = Campaign::create(['name' => 'Rundmail', 'type' => 'email', 'language' => 'de', 'body' => self::BODY]);
        $template = CampaignTemplate::create(['name' => 'Vorlage', 'slug' => 'vorlage-test', 'type' => 'email', 'language' => 'de', 'body' => self::BODY]);

        foreach ([
            route('admin.campaigns.create'),
            route('admin.campaign-templates.create'),
        ] as $url) {
            $this->get($url)->assertOk()->assertSee('data-editor-frame', false);
        }

        foreach ([
            route('admin.campaigns.edit', $campaign),
            route('admin.campaign-templates.edit', $template),
        ] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('data-editor-frame', false)
                ->assertSee(self::BODY);
        }
    }

    public function test_saving_keeps_the_html_unchanged(): void
    {
        $this->actingAs(User::factory()->create());

        $campaign = Campaign::create(['name' => 'Rundmail', 'type' => 'email', 'language' => 'de']);

        $this->put(route('admin.campaigns.update', $campaign), [
            'name' => 'Rundmail',
            'type' => 'email',
            'language' => 'de',
            'body' => self::BODY,
        ])->assertSessionHasNoErrors();

        $this->assertSame(self::BODY, $campaign->fresh()->body);
    }
}
