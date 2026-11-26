<?php

namespace Tests\Feature;

use App\Models\Scholar;
use Database\Seeders\ScholarSeeder;
use Database\Seeders\ScholarSourceSeeder;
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

    public function test_show_note_says_not_reviewed_until_a_source_is_reviewed(): void
    {
        $scholar = $this->makeScholar();
        $scholar->sources()->create(['title' => 'Work']);

        $this->get('/scholars/src')
            ->assertOk()
            ->assertSee('has not yet been reviewed by a scholar');

        $scholar->sources()->update(['status' => 'reviewed']);

        $this->get('/scholars/src')
            ->assertOk()
            ->assertSee('Some sources have been marked as reviewed')
            ->assertDontSee('has not yet been reviewed by a scholar');
    }

    public function test_index_note_points_to_the_sources_tab_without_claiming_review(): void
    {
        $this->makeScholar();

        $this->get(route('scholars.index'))
            ->assertOk()
            ->assertSee('Each profile has a Sources tab')
            ->assertDontSee('have been marked as reviewed');
    }

    public function test_source_seeder_removes_stale_pending_rows_but_keeps_reviewed_ones(): void
    {
        $this->seed(ScholarSeeder::class);

        $scholar = Scholar::where('slug', 'imam-malik')->firstOrFail();
        $scholar->sources()->create(['title' => 'Stale Pending Work']);
        $scholar->sources()->create(['title' => 'Stale Reviewed Work', 'status' => 'reviewed']);

        $this->seed(ScholarSourceSeeder::class);

        $this->assertFalse($scholar->sources()->where('title', 'Stale Pending Work')->exists());
        $this->assertTrue($scholar->sources()->where('title', 'Stale Reviewed Work')->exists());
    }

    public function test_every_imam_lists_the_base_series_parts_with_links(): void
    {
        $this->seed(ScholarSeeder::class);

        foreach (Scholar::with('sources')->get() as $scholar) {
            $parts = $scholar->sources->filter(fn ($source) => str_starts_with($source->title, 'Four Imams, Part '));

            $this->assertGreaterThanOrEqual(3, $parts->count(), $scholar->slug);

            foreach ($parts as $part) {
                $this->assertStringContainsString(config('scholars.base_source.author'), $part->author);
                $this->assertStringContainsString('https://www.islam21c.com/islamic-thought/', (string) $part->details);
            }
        }
    }
}
