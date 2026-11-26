<?php

namespace Tests\Feature;

use App\Models\Scholar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ScholarPagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeScholar(string $slug, int $birth, array $overrides = []): Scholar
    {
        return Scholar::create(array_merge([
            'name' => ucfirst($slug),
            'arabic_name' => 'اسم',
            'birth_ah' => $birth,
            'death_ah' => $birth + 70,
            'madhab' => 'hanafi',
            'biography' => 'Bio',
            'early_life' => 'Early',
            'slug' => $slug,
        ], $overrides));
    }

    public function test_index_lists_scholars_ordered_by_birth(): void
    {
        $this->makeScholar('later', 150, ['madhab' => 'shafi_i']);
        $this->makeScholar('earlier', 80);

        $this->get(route('scholars.index'))
            ->assertOk()
            ->assertSeeInOrder(['Earlier', 'Later'])
            ->assertSee("Shafi'i");
    }

    public function test_show_resolves_by_slug(): void
    {
        $this->makeScholar('abu-hanifa', 80);

        $this->get('/scholars/abu-hanifa')
            ->assertOk()
            ->assertSee('Abu-hanifa');
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/scholars/does-not-exist')->assertNotFound();
    }

    public function test_numeric_id_does_not_resolve(): void
    {
        $scholar = $this->makeScholar('abu-hanifa', 80);

        $this->get('/scholars/'.$scholar->id)->assertNotFound();
    }

    public function test_write_routes_do_not_exist(): void
    {
        $this->makeScholar('abu-hanifa', 80);

        $this->get('/scholars/create')->assertNotFound();
        $this->post('/scholars')->assertStatus(405);
        $this->delete('/scholars/abu-hanifa')->assertStatus(405);
    }

    public function test_html_in_text_is_escaped(): void
    {
        $this->makeScholar('xss', 80, [
            'biography' => '<script>alert(1)</script>',
            'early_life' => '<b>bold</b>',
            'trials' => '<img src=x onerror=alert(1)>',
        ]);

        $this->get('/scholars/xss')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<b>bold</b>', false)
            ->assertDontSee('<img src=x', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_honorific_is_wrapped_in_span_on_show_page(): void
    {
        $this->makeScholar('honor', 80, ['biography' => 'Prophet ﷺ']);

        $this->get('/scholars/honor')
            ->assertOk()
            ->assertSee('<span class="arabic-symbol">ﷺ</span>', false);
    }

    private function addRelatedRows(Scholar $scholar, int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $scholar->quotes()->create([
                'quote_arabic' => 'نص',
                'quote_english' => 'Text',
                'source' => 'Src',
            ]);
            $scholar->students()->create(['name' => 'Student']);
            $scholar->works()->create(['title' => 'Work']);
            $scholar->teachings()->create([
                'title' => 'Teaching',
                'content' => 'Content',
                'order_index' => $i + 1,
            ]);
        }
    }

    private function queryLog(string $url): array
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get($url)->assertOk();
        $log = DB::getQueryLog();
        DB::disableQueryLog();

        return array_column($log, 'query');
    }

    public function test_show_page_query_count_does_not_grow_with_related_rows(): void
    {
        $scholar = $this->makeScholar('queries', 80);

        // Warm-up request: removes first-request effects (session, cache).
        $this->get('/scholars/queries')->assertOk();

        $this->addRelatedRows($scholar, 1);
        $small = $this->queryLog('/scholars/queries');

        $this->addRelatedRows($scholar, 10);
        $large = $this->queryLog('/scholars/queries');

        $this->assertSame(
            count($small),
            count($large),
            "Query count grows with related rows.\nSMALL:\n".implode("\n", $small)
                ."\nLARGE:\n".implode("\n", $large)
        );
    }

    public function test_only_read_routes_exist(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->uri(), 'scholars'))
            ->values();

        $names = $routes->map->getName()->sort()->values()->all();

        $this->assertSame(['scholars.index', 'scholars.show'], $names);

        foreach ($routes as $route) {
            $this->assertSame(['GET', 'HEAD'], $route->methods());
        }
    }

    public function test_honorific_is_wrapped_in_every_text_field(): void
    {
        $scholar = $this->makeScholar('all-fields', 80, [
            'biography' => 'BioX ﷺ',
            'early_life' => 'EarlyX ﷺ',
            'trials' => 'TrialsX ﷺ',
        ]);
        $scholar->quotes()->create([
            'quote_arabic' => 'نص ﷺ',
            'quote_english' => 'QuoteEnX ﷺ',
            'source' => 'SourceX ﷺ',
        ]);
        $scholar->students()->create(['name' => 'StudentX ﷺ', 'description' => 'StudentDescX ﷺ']);
        $scholar->works()->create(['title' => 'WorkX ﷺ', 'description' => 'WorkDescX ﷺ']);
        $scholar->teachings()->create(['title' => 'T', 'content' => 'ContentX ﷺ', 'order_index' => 1]);

        $html = $this->get('/scholars/all-fields')->assertOk()->getContent();

        foreach (['BioX', 'EarlyX', 'TrialsX', 'نص', 'QuoteEnX', 'SourceX', 'StudentX', 'StudentDescX', 'WorkX', 'WorkDescX', 'ContentX'] as $marker) {
            $this->assertStringContainsString(
                $marker.' <span class="arabic-symbol">ﷺ</span>',
                $html,
                "Honorific not wrapped after: {$marker}"
            );
        }
    }

    public function test_source_note_is_shown_on_index_and_show_pages(): void
    {
        $this->makeScholar('note', 80);

        $this->get(route('scholars.index'))
            ->assertOk()
            ->assertSee('About this content')
            ->assertDontSee('see the Sources tab');

        $this->get('/scholars/note')
            ->assertOk()
            ->assertSee('About this content')
            ->assertSee('see the Sources tab');
    }

    public function test_notes_name_the_base_source(): void
    {
        $this->makeScholar('base', 80);

        foreach ([route('scholars.index'), '/scholars/base'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee(config('scholars.base_source.author'))
                ->assertSee(config('scholars.base_source.publisher'));
        }
    }
}
