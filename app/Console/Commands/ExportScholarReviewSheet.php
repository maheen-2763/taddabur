<?php

namespace App\Console\Commands;

use App\Models\Scholar;
use Illuminate\Console\Command;

class ExportScholarReviewSheet extends Command
{
    protected $signature = 'scholars:export-review-sheet {path? : Output CSV path (defaults to storage/app)}';

    protected $description = 'Export the Four Imams claim checks to a CSV file for scholar review (opens in Excel)';

    private const LABELS = [
        'found' => 'Found in the cited source',
        'differs' => 'Accounts differ',
        'unverified' => 'Not verified',
    ];

    public function handle(): int
    {
        $path = $this->argument('path') ?? storage_path('app/scholar-review-sheet.csv');

        $scholars = Scholar::with('claimChecks')->orderBy('birth_ah')->orderBy('id')->get();

        if ($scholars->sum(fn($scholar) => $scholar->claimChecks->count()) === 0) {
            $this->error('No claim checks found. Run the ScholarSeeder first.');

            return self::FAILURE;
        }

        $handle = @fopen($path, 'w');

        if ($handle === false) {
            $this->error("Cannot write to {$path}");

            return self::FAILURE;
        }

        // UTF-8 byte order mark so Excel reads the file as UTF-8.
        fwrite($handle, "\xEF\xBB\xBF");
        $this->writeRow($handle, ['Imam', '#', 'Statement', 'Label', 'Source we used', 'Your verdict', 'Volume and page']);

        $rows = 0;

        foreach ($scholars as $scholar) {
            foreach ($scholar->claimChecks as $index => $check) {
                $this->writeRow($handle, [
                    $scholar->name,
                    $index + 1,
                    $check->claim,
                    self::LABELS[$check->result] ?? $check->result,
                    $check->source_ref ?? '',
                    '',
                    '',
                ]);
                $rows++;
            }
        }

        fclose($handle);

        $this->info("Exported {$rows} statements to {$path}");

        return self::SUCCESS;
    }

    private function writeRow($handle, array $row): void
    {
        $row = array_map(fn($value) => $this->safe((string) $value), $row);

        fputcsv($handle, $row, ',', '"', '', "\r\n");
    }

    private function safe(string $value): string
    {
        // Stop Excel from treating a cell as a formula.
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
