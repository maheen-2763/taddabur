<?php

namespace Tests\Feature;

use App\Models\Scholar;
use App\Models\ScholarClaimCheck;
use Database\Seeders\ScholarClaimCheckSeeder;
use Database\Seeders\ScholarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScholarClaimChecksTest extends TestCase
{
    use RefreshDatabase;

    private function makeScholar(): Scholar
    {
        return Scholar::create([
            'name' => 'Check Test',
            'arabic_name' => 'اسم',
            'birth_ah' => 80,
            'death_ah' => 150,
            'madhab' => 'hanafi',
            'biography' => 'Bio',
            'early_life' => 'Early',
            'slug' => 'chk',
        ]);
    }

    public function test_default_message_is_shown_when_nothing_was_checked(): void
    {
        $this->makeScholar();

        $this->get('/scholars/chk')
            ->assertOk()
            ->assertSee('What we checked')
            ->assertSee('has not been individually checked');
    }

    public function test_checks_are_grouped_under_honest_headings(): void
    {
        $scholar = $this->makeScholar();
        $scholar->claimChecks()->create([
            'claim' => 'FoundClaim',
            'result' => 'found',
            'source_ref' => 'Ref A, p. 1',
        ]);
        $scholar->claimChecks()->create(['claim' => 'DiffersClaim', 'result' => 'differs']);
        $scholar->claimChecks()->create(['claim' => 'UnverifiedClaim', 'result' => 'unverified']);

        $this->get('/scholars/chk')
            ->assertOk()
            ->assertSeeInOrder([
                'Found in the cited source',
                'FoundClaim',
                'Ref A, p. 1',
                'Accounts differ',
                'DiffersClaim',
                'Not verified',
                'UnverifiedClaim',
            ])
            ->assertDontSee('has not been individually checked');
    }

    public function test_group_heading_is_hidden_when_it_has_no_rows(): void
    {
        $scholar = $this->makeScholar();
        $scholar->claimChecks()->create(['claim' => 'OnlyFound', 'result' => 'found']);

        $this->get('/scholars/chk')
            ->assertOk()
            ->assertSee('Found in the cited source')
            ->assertDontSee('Accounts differ')
            ->assertDontSee('Not verified');
    }

    public function test_html_in_claims_is_escaped(): void
    {
        $this->makeScholar()->claimChecks()->create([
            'claim' => '<script>alert(1)</script>',
            'result' => 'found',
        ]);

        $this->get('/scholars/chk')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_every_seeded_imam_has_all_three_groups_and_source_refs(): void
    {
        $this->seed(ScholarSeeder::class);

        foreach (Scholar::with('claimChecks')->get() as $scholar) {
            foreach (['found', 'differs', 'unverified'] as $result) {
                $this->assertGreaterThanOrEqual(
                    1,
                    $scholar->claimChecks->where('result', $result)->count(),
                    "{$scholar->slug}: {$result}"
                );
            }

            foreach ($scholar->claimChecks->whereIn('result', ['found', 'differs']) as $check) {
                $this->assertNotEmpty(
                    $check->source_ref,
                    "{$scholar->slug}: missing source for: {$check->claim}"
                );
            }

            foreach ($scholar->claimChecks->where('result', 'found') as $check) {
                $this->assertMatchesRegularExpression(
                    '/\bParts? \d/',
                    $check->source_ref,
                    "{$scholar->slug}: a found statement must cite the base series: {$check->claim}"
                );
            }
        }
    }

    public function test_reseeding_does_not_duplicate_rows(): void
    {
        $this->seed(ScholarSeeder::class);
        $this->seed(ScholarClaimCheckSeeder::class);
        $count = ScholarClaimCheck::count();

        $this->seed(ScholarClaimCheckSeeder::class);

        $this->assertSame($count, ScholarClaimCheck::count());
    }
}
