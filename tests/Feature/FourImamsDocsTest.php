<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FourImamsDocsTest extends TestCase
{
    use RefreshDatabase;

    private const TABLES = [
        'scholars',
        'scholar_teachings',
        'scholar_quotes',
        'scholar_students',
        'scholar_works',
        'scholar_sources',
        'scholar_claim_checks',
    ];

    private function section(): string
    {
        $path = base_path('docs/how-it-works.md');
        $this->assertFileExists($path);

        $found = preg_match(
            '/^## Four Imams[ \t]*\R(.*?)(?=^## |\z)/ms',
            file_get_contents($path),
            $match
        );

        $this->assertSame(1, $found, 'The "## Four Imams" section is missing from docs/how-it-works.md');

        return $match[1];
    }

    public function test_every_file_path_in_the_section_exists(): void
    {
        preg_match_all(
            '/`((?:app|config|database|resources|public|tests|routes|docs)\/[A-Za-z0-9_\-.\/]+)`/',
            $this->section(),
            $matches
        );

        $this->assertNotEmpty($matches[1], 'No file paths found in the section');

        foreach (array_unique($matches[1]) as $path) {
            $this->assertFileExists(base_path($path), "Documented path does not exist: {$path}");
        }
    }

    public function test_every_route_name_in_the_section_exists(): void
    {
        preg_match_all('/`(scholars\.[a-z]+)`/', $this->section(), $matches);

        $this->assertNotEmpty($matches[1], 'No route names found in the section');

        foreach (array_unique($matches[1]) as $name) {
            $this->assertTrue(Route::has($name), "Documented route does not exist: {$name}");
        }
    }

    public function test_every_artisan_command_in_the_section_exists(): void
    {
        preg_match_all('/php artisan ([a-z][a-z\-:]*)/', $this->section(), $matches);

        $this->assertNotEmpty($matches[1], 'No artisan commands found in the section');

        $commands = array_keys(Artisan::all());

        foreach (array_unique($matches[1]) as $name) {
            $this->assertContains($name, $commands, "Documented command does not exist: {$name}");
        }
    }

    public function test_every_table_is_documented_and_exists(): void
    {
        $section = $this->section();

        foreach (self::TABLES as $table) {
            $this->assertStringContainsString("`{$table}`", $section, "Table is not documented: {$table}");
            $this->assertTrue(Schema::hasTable($table), "Documented table does not exist: {$table}");
        }
    }

    private function normalize(string $text): string
    {
        return trim(preg_replace('/\s+/', ' ', $text));
    }

    public function test_labels_and_notices_in_the_docs_match_the_app(): void
    {
        $section = $this->normalize($this->section());
        $claimChecks = $this->normalize(
            file_get_contents(resource_path('views/scholars/partials/claim-checks.blade.php'))
        );
        $sourceModel = $this->normalize(file_get_contents(app_path('Models/ScholarSource.php')));

        foreach (['Found in the cited source', 'Accounts differ', 'Not verified'] as $label) {
            $this->assertStringContainsString($label, $section, "Docs do not mention: {$label}");
            $this->assertStringContainsString($label, $claimChecks, "App does not show: {$label}");
        }

        foreach (['Pending review', 'Reviewed'] as $label) {
            $this->assertStringContainsString($label, $section, "Docs do not mention: {$label}");
            $this->assertStringContainsString($label, $sourceModel, "App does not use: {$label}");
        }

        $notices = [
            'views/scholars/partials/quotes.blade.php' => 'Quotes are added only after their wording and source have been checked.',
            'views/scholars/partials/source-note.blade.php' => 'has not yet been reviewed by a scholar',
        ];

        foreach ($notices as $view => $text) {
            $this->assertStringContainsString(
                $text,
                $this->normalize(file_get_contents(resource_path($view))),
                "App does not say: {$text}"
            );
            $this->assertStringContainsString($text, $section, "Docs do not mention: {$text}");
        }
    }

    public function test_docs_name_the_base_source(): void
    {
        $section = $this->section();

        $this->assertStringContainsString(config('scholars.base_source.author'), $section);
        $this->assertStringContainsString(config('scholars.base_source.publisher'), $section);
        $this->assertStringContainsString('`config/scholars.php`', $section);
    }
}
