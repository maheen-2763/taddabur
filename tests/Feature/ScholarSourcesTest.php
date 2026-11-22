<?php

namespace Tests\Feature;

use App\Models\Scholar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScholarSourcesTest extends TestCase
{
    use RefreshDatabase;

    private function makeScholar(): Scholar
    {
        return Scholar::create([
            'name' => 'Source Test',
            'arabic_name' => 'اسم',
            'birth_ah' => 80,
            'death_ah' => 150,
            'madhab' => 'hanafi',
            'biography' => 'Bio',
            'early_life' => 'Early',
            'slug' => 'src',
        ]);
    }

    public function test_sources_tab_lists_sources_with_status_badges(): void
    {
        $scholar = $this->makeScholar();
        $scholar->sources()->create(['title' => 'Pending Work', 'author' => 'Author A']);
        $scholar->sources()->create(['title' => 'Reviewed Work', 'status' => 'reviewed']);

        $html = $this->get('/scholars/src')
            ->assertOk()
            ->assertSee('data-bs-target="#sources"', false)
            ->assertSee('id="sources"', false)
            ->assertSee('Pending Work')
            ->assertSee('Author A')
            ->assertSee('Reviewed Work')
            ->getContent();

        $this->assertMatchesRegularExpression(
            '#<span[^>]*bg-secondary[^>]*>\s*Pending review\s*</span>#',
            $html
        );
        $this->assertMatchesRegularExpression(
            '#<span[^>]*bg-success[^>]*>\s*Reviewed\s*</span>#',
            $html
        );
    }

    public function test_sources_tab_shows_empty_state(): void
    {
        $this->makeScholar();

        $this->get('/scholars/src')
            ->assertOk()
            ->assertSee('No sources recorded yet.');
    }

    public function test_new_source_defaults_to_pending(): void
    {
        $source = $this->makeScholar()->sources()->create(['title' => 'Work']);

        $this->assertSame('pending', $source->fresh()->status);
    }

    public function test_show_page_note_points_to_sources_tab(): void
    {
        $this->makeScholar();

        $this->get('/scholars/src')->assertOk()->assertSee('see the Sources tab');
    }
}
