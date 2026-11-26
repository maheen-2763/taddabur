<?php

namespace Tests\Feature;

use App\Models\Scholar;
use App\Models\ScholarClaimCheck;
use App\Models\ScholarClaimCheck as Check;
use App\Models\ScholarQuote;
use App\Models\ScholarSource;
use App\Models\ScholarStudent;
use App\Models\ScholarTeaching;
use App\Models\ScholarWork;
use Database\Seeders\ScholarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScholarSeederTest extends TestCase
{
    use RefreshDatabase;

    private const SLUGS = [
        'imam-abu-hanifa',
        'imam-malik',
        'imam-al-shafii',
        'imam-ahmad-ibn-hanbal',
    ];

    /** The base series names no books for these imams, so the Works tab stays empty. */
    private const IMAMS_WITHOUT_WORKS = ['imam-abu-hanifa'];

    /** Claims that could not be verified and must not appear in the page text. */
    private const REMOVED_CLAIMS = [
        '27,647',
        'silk merchant',
        '7,000 times',
        '900 scholars',
        'age of 17',
        'largest hadith collection',
        'dictated by al-Shafi',
        'Kitab al-Zuhd',
        'Kitab al-Sunnah',
        '(232 AH)',
        'proof of God',
        '28 months',
        '34 lashes',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ScholarSeeder::class);
    }

    public function test_exactly_four_imams_with_unique_madhabs(): void
    {
        $this->assertSame(4, Scholar::count());
        $this->assertEqualsCanonicalizing(self::SLUGS, Scholar::pluck('slug')->all());
        $this->assertEqualsCanonicalizing(
            ['hanafi', 'maliki', 'shafi_i', 'hanbali'],
            Scholar::pluck('madhab')->all()
        );
    }

    public function test_birth_and_death_years_are_correct(): void
    {
        $expected = [
            'imam-abu-hanifa' => [80, 150],
            'imam-malik' => [93, 179],
            'imam-al-shafii' => [150, 204],
            'imam-ahmad-ibn-hanbal' => [164, 241],
        ];

        foreach ($expected as $slug => [$birth, $death]) {
            $scholar = Scholar::where('slug', $slug)->firstOrFail();
            $this->assertSame($birth, (int) $scholar->birth_ah, $slug);
            $this->assertSame($death, (int) $scholar->death_ah, $slug);
        }
    }

    public function test_each_imam_has_complete_related_data(): void
    {
        $scholars = Scholar::with(['teachings', 'students', 'works', 'sources', 'claimChecks'])->get();

        foreach ($scholars as $scholar) {
            $this->assertNotEmpty($scholar->biography, $scholar->slug);
            $this->assertNotEmpty($scholar->early_life, $scholar->slug);
            $this->assertNotEmpty($scholar->trials, $scholar->slug);
            $this->assertGreaterThanOrEqual(1, $scholar->teachings->count(), $scholar->slug);
            $this->assertGreaterThanOrEqual(1, $scholar->students->count(), $scholar->slug);
            $this->assertGreaterThanOrEqual(1, $scholar->sources->count(), $scholar->slug);
            $this->assertGreaterThanOrEqual(1, $scholar->claimChecks->count(), $scholar->slug);

            if (! in_array($scholar->slug, self::IMAMS_WITHOUT_WORKS, true)) {
                $this->assertGreaterThanOrEqual(1, $scholar->works->count(), $scholar->slug);
            }
        }
    }

    public function test_removed_claims_do_not_reappear_in_page_text(): void
    {
        $text = implode("\n", array_merge(
            Scholar::all()->flatMap(fn ($s) => [$s->biography, $s->early_life, $s->trials])->all(),
            ScholarStudent::all()->flatMap(fn ($r) => [$r->name, $r->description])->all(),
            ScholarWork::all()->flatMap(fn ($r) => [$r->title, $r->description])->all(),
            ScholarTeaching::all()->flatMap(fn ($r) => [$r->title, $r->content])->all(),
        ));

        foreach (self::REMOVED_CLAIMS as $claim) {
            $this->assertFalse(
                stripos($text, $claim) !== false,
                "Removed claim is back in the page text: {$claim}"
            );
        }
    }

    public function test_every_seeded_student_has_an_arabic_name(): void
    {
        $missing = ScholarStudent::whereNull('arabic_name')->pluck('name')->all();

        $this->assertSame([], $missing, 'Students without an Arabic name: '.implode(', ', $missing));
    }

    public function test_al_hakam_is_not_used_as_a_source(): void
    {
        $this->assertSame(0, ScholarSource::where('title', 'like', '%Hakam%')->orWhere('author', 'like', '%Hakam%')->count());
        $this->assertSame(0, Check::where('source_ref', 'like', '%Hakam%')->count());
    }

    public function test_any_seeded_quote_has_arabic_english_and_a_real_source(): void
    {
        foreach (ScholarQuote::all() as $quote) {
            $this->assertMatchesRegularExpression('/\p{Arabic}/u', $quote->quote_arabic);
            $this->assertNotEmpty(trim($quote->quote_english));
            $this->assertNotEmpty(trim((string) $quote->source));
            $this->assertDoesNotMatchRegularExpression(
                '/attributed|widely transmitted/i',
                (string) $quote->source,
                'Vague source: '.$quote->quote_english
            );
        }

        // No quotes are seeded until their wording and source are checked.
        $this->addToAssertionCount(1);
    }

    public function test_quotes_tab_explains_why_no_quotes_are_shown(): void
    {
        $this->get('/scholars/imam-malik')
            ->assertOk()
            ->assertSee('Quotes are added only after');
    }

    public function test_works_tab_explains_an_empty_list(): void
    {
        $this->get('/scholars/imam-abu-hanifa')
            ->assertOk()
            ->assertSee('We list only works named in the base source');
    }

    public function test_seeder_is_idempotent_refreshes_text_and_keeps_reviewed_status(): void
    {
        $counts = fn () => [
            Scholar::count(),
            ScholarStudent::count(),
            ScholarWork::count(),
            ScholarTeaching::count(),
            ScholarSource::count(),
            ScholarClaimCheck::count(),
        ];

        $before = $counts();
        Scholar::where('slug', 'imam-malik')->update(['biography' => 'stale']);
        $source = ScholarSource::firstOrFail();
        $source->update(['status' => 'reviewed']);

        $this->seed(ScholarSeeder::class);

        $this->assertSame($before, $counts());
        $this->assertNotSame('stale', Scholar::where('slug', 'imam-malik')->value('biography'));
        $this->assertSame('reviewed', $source->fresh()->status);
    }

    public function test_every_seeded_imam_page_renders(): void
    {
        foreach (self::SLUGS as $slug) {
            $this->get(route('scholars.show', $slug))->assertOk();
        }

        $this->get(route('scholars.index'))
            ->assertOk()
            ->assertSeeInOrder(['Abu Hanifa', 'Imam Malik', 'al-Shafi', 'Ahmad ibn Hanbal']);
    }
}
