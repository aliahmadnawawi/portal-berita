<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsAndReportsRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_ads_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.settings.ads.update'), [
                'adsense_publisher_id' => 'ca-pub-123456',
                'adsense_script' => '<script async src="https://example.test/ads.js"></script>',
                'banner_top_html' => '<div>Top</div>',
                'banner_inline_html' => '<div>Inline</div>',
                'banner_footer_html' => '<div>Footer</div>',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('site_settings', [
            'key' => 'adsense_publisher_id',
            'value' => 'ca-pub-123456',
        ]);
        $this->assertDatabaseHas('site_settings', [
            'key' => 'banner_inline_html',
            'value' => '<div>Inline</div>',
        ]);
    }

    public function test_admin_can_add_channel_and_topic(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.settings.taxonomy.channels.store'), [
                'name' => 'Bisnis',
                'slug' => 'bisnis',
                'description' => 'Kanal bisnis',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'name' => 'Bisnis',
            'slug' => 'bisnis',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.settings.taxonomy.topics.store'), [
                'name' => 'Startup',
                'slug' => 'startup',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tags', [
            'name' => 'Startup',
            'slug' => 'startup',
        ]);
    }

    public function test_admin_can_access_report_endpoints(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard.reports.trend-data'))
            ->assertOk()
            ->assertJsonStructure([
                'daily' => ['labels', 'views', 'unique', 'published'],
                'weekly' => ['labels', 'views', 'unique', 'published'],
            ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.reports.export'));
        $response->assertOk();
        $this->assertStringContainsString(
            'text/csv',
            (string) $response->headers->get('content-type')
        );
    }
}


