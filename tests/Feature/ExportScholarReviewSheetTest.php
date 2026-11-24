<?php

namespace Tests\Feature;

use App\Models\Scholar;
use App\Models\ScholarClaimCheck;
use Database\Seeders\ScholarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportScholarReviewSheetTest extends TestCase
{
    use RefreshDatabase;

    private string $path;

    protected function setUp(): void
    {
        parent::setUp();
        $this->path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'review-sheet-' . uniqid() . '.csv';
    }

    protected function tearDown(): void
    {
        @unlink($this->path);
        parent::tearDown();
    }

    private function readCsv(): array
    {
        $contents = file_get_contents($this->path);
        $this->assertStringStartsWith("\xEF\xBB\xBF", $contents, 'Missing UTF-8 BOM');

        $handle = fopen($this->path, 'r');
        fread($handle, 3);

        $rows = [];
        while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        return $rows;
    }

    public function test_exports_every_claim_check_with_blank_reviewer_columns(): void
    {
        $this->seed(ScholarSeeder::class);

        $this->artisan('scholars:export-review-sheet', ['path' => $this->path])->assertSuccessful();

        $rows = $this->readCsv();
        $header = array_shift($rows);

        $this->assertSame(
            ['Imam', '#', 'Statement', 'Label', 'Source we used', 'Your verdict', 'Volume and page'],
            $header
        );
        $this->assertCount(ScholarClaimCheck::count(), $rows);

        foreach ($rows as $row) {
            $this->assertCount(7, $row);
            $this->assertContains($row[3], ['Found in the cited source', 'Accounts differ', 'Not verified']);
            $this->assertSame('', $row[5]);
            $this->assertSame('', $row[6]);
        }
    }

    public function test_imams_are_in_birth_order_and_numbering_restarts(): void
    {
        $this->seed(ScholarSeeder::class);
        $this->artisan('scholars:export-review-sheet', ['path' => $this->path])->assertSuccessful();

        $rows = $this->readCsv();
        array_shift($rows);

        $firstRows = array_values(array_filter($rows, fn($row) => $row[1] === '1'));

        $this->assertSame(
            ['Imam Abu Hanifa', 'Imam Malik', "Imam al-Shafi'i", 'Imam Ahmad ibn Hanbal'],
            array_column($firstRows, 0)
        );
    }

    public function test_formula_like_text_is_neutralised(): void
    {
        $scholar = Scholar::create([
            'name'        => 'Formula Test',
            'arabic_name' => 'اسم',
            'birth_ah'    => 80,
            'death_ah'    => 150,
            'madhab'      => 'hanafi',
            'biography'   => 'Bio',
            'early_life'  => 'Early',
            'slug'        => 'formula',
        ]);
        $scholar->claimChecks()->create(['claim' => '=1+1', 'result' => 'found', 'source_ref' => '+cmd']);

        $this->artisan('scholars:export-review-sheet', ['path' => $this->path])->assertSuccessful();

        $rows = $this->readCsv();

        $this->assertSame("'=1+1", $rows[1][2]);
        $this->assertSame("'+cmd", $rows[1][4]);
    }

    public function test_fails_when_there_is_nothing_to_export(): void
    {
        $this->artisan('scholars:export-review-sheet', ['path' => $this->path])->assertFailed();

        $this->assertFileDoesNotExist($this->path);
    }

    public function test_fails_when_the_file_cannot_be_written(): void
    {
        $this->seed(ScholarSeeder::class);

        $this->artisan('scholars:export-review-sheet', [
            'path' => sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'no-such-dir-' . uniqid() . DIRECTORY_SEPARATOR . 'x.csv',
        ])->assertFailed();
    }
}
