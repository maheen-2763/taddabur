<?php

namespace Tests\Feature;

use Database\Seeders\ScholarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScholarLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ScholarSeeder::class);
    }

    private function sidebarHtml(string $url): string
    {
        $html = $this->get($url)->assertOk()->getContent();

        preg_match('#<aside[^>]*id="scholarsSidebar".*?</aside>#s', $html, $match);
        $this->assertNotEmpty($match, 'Sidebar was not rendered');

        return $match[0];
    }

    public function test_sidebar_lists_four_imams_in_birth_order(): void
    {
        $sidebar = $this->sidebarHtml(route('scholars.index'));

        $this->assertSame(4, substr_count($sidebar, 'sidebar-madhab-dot'));

        $positions = array_map(
            fn (string $slug) => strpos($sidebar, "/scholars/{$slug}"),
            ['imam-abu-hanifa', 'imam-malik', 'imam-al-shafii', 'imam-ahmad-ibn-hanbal']
        );

        $this->assertNotContains(false, $positions, 'A slug link is missing');
        $sorted = $positions;
        sort($sorted);
        $this->assertSame($sorted, $positions, 'Sidebar is not in birth order');
    }

    public function test_only_current_imam_is_active_on_show_page(): void
    {
        $sidebar = $this->sidebarHtml('/scholars/imam-malik');

        $this->assertSame(1, substr_count($sidebar, 'sidebar-nav-link active'));
        $this->assertMatchesRegularExpression(
            '#href="[^"]*/scholars/imam-malik"\s+class="sidebar-nav-link active"#',
            $sidebar
        );
        $this->assertStringContainsString('aria-current="page"', $sidebar);
    }

    public function test_all_scholars_link_is_active_on_index(): void
    {
        $sidebar = $this->sidebarHtml(route('scholars.index'));

        $this->assertSame(1, substr_count($sidebar, 'sidebar-nav-link active'));
        $this->assertMatchesRegularExpression(
            '#href="[^"]*/scholars"\s+class="sidebar-nav-link active"#',
            $sidebar
        );
    }

    public function test_breadcrumb_shows_index_link_and_scholar_name(): void
    {
        $this->get('/scholars/imam-malik')
            ->assertOk()
            ->assertSeeInOrder(['scholars-topbar', route('scholars.index'), 'Imam Malik'], false);
    }

    public function test_mobile_toggle_is_accessible_and_has_no_inline_handlers(): void
    {
        foreach ([route('scholars.index'), '/scholars/imam-malik'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertStringContainsString('aria-controls="scholarsSidebar"', $html);
            $this->assertStringContainsString('js/scholars.js', $html);
            $this->assertStringContainsString('css/scholars.css', $html);

            preg_match('#<button[^>]*id="sidebarToggle"[^>]*>#s', $html, $toggle);
            preg_match('#<div[^>]*id="sidebarOverlay"[^>]*>#s', $html, $overlay);

            $this->assertNotEmpty($toggle, 'Toggle button is missing');
            $this->assertNotEmpty($overlay, 'Overlay is missing');
            $this->assertStringNotContainsString('onclick', $toggle[0]);
            $this->assertStringNotContainsString('onclick', $overlay[0]);
            $this->assertStringNotContainsString('openSidebar', $html);
            $this->assertStringNotContainsString('closeSidebar', $html);
        }
    }

    public function test_mobile_sidebar_starts_below_the_navbar(): void
    {
        $css = file_get_contents(public_path('css/scholars.css'));
        $js = file_get_contents(public_path('js/scholars.js'));

        $this->assertStringContainsString('--scholars-offset', $js);
        $this->assertMatchesRegularExpression('/\.scholars-sidebar\s*\{[^}]*top:\s*var\(--scholars-offset/s', $css);
        $this->assertMatchesRegularExpression('/\.sidebar-overlay\s*\{[^}]*top:\s*var\(--scholars-offset/s', $css);
    }
}
