<?php

namespace Database\Seeders;

use App\Models\Scholar;
use App\Models\ScholarSource;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScholarSourceSeeder extends Seeder
{
    private const FOOTNOTES = "Cited in the series' footnotes; not yet consulted.";

    private const COMPARISON = 'Consulted online only to compare with the series; see "What we checked".';

    /** Base series parts: number => [title, publication date, url slug]. */
    private const PARTS = [
        1 => ['A Unique Perspective', '22 September 2021', 'four-imams-a-unique-perspective'],
        2 => ['The Great Debater', '28 September 2021', 'four-imams-the-great-debater'],
        3 => ['Star of the Scholars', '6 October 2021', 'four-imams-star-of-the-scholars'],
        4 => ['The Imam of Madinah', '13 October 2021', 'four-imams-the-imam-of-madinah'],
        5 => ['Like Teacher, Like Student', '20 October 2021', 'four-imams-like-teacher-like-student'],
        6 => ['A Teenage Jurist', '27 October 2021', 'four-imams-a-teenage-jurist'],
        7 => ['Departing the World in Egypt', '3 November 2021', 'four-imams-departing-from-egypt'],
        8 => ['The Son of a Soldier', '19 November 2021', 'four-imams-the-son-of-a-soldier'],
        9 => ['The Rise of Fitna', '24 November 2021', 'four-imams-the-rise-of-fitna'],
        10 => ['Legacies Like No Other', '3 December 2021', 'four-imams-legacies-like-no-other'],
    ];

    /**
     * New rows start as "pending" and stay that way until a qualified reviewer has
     * checked the claims against the work. Re-running never changes the status of an
     * existing row, and it removes only stale rows that are still pending.
     */
    public function run(): void
    {
        DB::transaction(function () {
            foreach ($this->sources() as $slug => $rows) {
                $scholar = Scholar::where('slug', $slug)->firstOrFail();
                $titles = [];

                foreach ($rows as [$title, $author, $details]) {
                    $titles[] = $title;

                    ScholarSource::updateOrCreate(
                        ['scholar_id' => $scholar->id, 'title' => $title],
                        ['author' => $author, 'details' => $details]
                    );
                }

                ScholarSource::where('scholar_id', $scholar->id)
                    ->where('status', 'pending')
                    ->whereNotIn('title', $titles)
                    ->delete();
            }
        });
    }

    private function seriesRows(array $numbers): array
    {
        $base = config('scholars.base_source');
        $author = "{$base['author']} ({$base['publisher']})";

        return array_map(function (int $number) use ($author) {
            [$name, $date, $slug] = self::PARTS[$number];

            return [
                "Four Imams, Part {$number}: {$name}",
                $author,
                "Published {$date}. https://www.islam21c.com/islamic-thought/{$slug}/",
            ];
        }, $numbers);
    }

    private function sources(): array
    {
        $f = self::FOOTNOTES;
        $c = self::COMPARISON;

        return [
            'imam-abu-hanifa' => array_merge($this->seriesRows([1, 2, 6]), [
                ['Tarikh Baghdad', 'al-Khatib al-Baghdadi', $f],
                ["Siyar A'lam al-Nubala", 'al-Dhahabi', $f],
                ['Al-Bidaya wa al-Nihaya', 'Ibn Kathir', $f],
                ['Abu Hanifa', 'Muhammad Abu Zahra', $f],
                ['Abu Hanifah', 'Encyclopaedia Britannica', $c],
                ['Abu Hanifah (Research Starters)', 'EBSCO', $c],
                ['Abu Hanifa', 'Wikipedia contributors', $c],
                ['Abu Hanifa (Wikishia)', 'Wikishia', $c],
                ['Abu Hanifa (Encyclopaedia Britannica, 1911 text via wehd.com)', 'Encyclopaedia Britannica', $c],
            ]),
            'imam-malik' => array_merge($this->seriesRows([3, 4, 5, 6]), [
                ['Tartib al-Madarik', 'Qadi Iyad', $f],
                ['Hilyat al-Awliya', "Abu Nu'aym al-Asbahani", $f],
                ["Siyar A'lam al-Nubala", 'al-Dhahabi', $f],
                ['Malik Ibn Anas', 'Encyclopedia.com', $c],
                ['A brief biography of Imam Malik (answer 119256)', 'IslamQA', $c],
                ['Malik ibn Anas', 'Wikipedia contributors', $c],
                ['Imam Malik profile', 'Arab News', $c],
                ['The Persecution of Imam Malik', 'rahsiasufi.blogspot.com (a blog)', $c],
                ['The Four Imams (sample pages)', 'Ali Hammuda, adapted by Zimarina Sarwar (The Islamic Foundation, 2024)', $c],
            ]),
            'imam-al-shafii' => array_merge($this->seriesRows([3, 5, 6, 7]), [
                ['Tarikh Dimashq', 'Ibn Asakir', $f],
                ['Hilyat al-Awliya', "Abu Nu'aym al-Asbahani", $f],
                ["Siyar A'lam al-Nubala", 'al-Dhahabi', $f],
                ["Wafayat al-A'yan", 'Ibn Khallikan', $f],
                ["Shafi'i, al-", 'Encyclopedia.com', $c],
                ['A brief biography of Imam ash-Shafa`i (answer 153652)', 'IslamQA', $c],
                ["Al-Shafi'i", 'Wikipedia contributors', $c],
                ['Imam Shafie: An outstanding scholar of fiqh', 'Arab News', $c],
                ["Muhammad b. Idris al-Shafi'i (draft page)", 'Wikishia', $c],
                ['Ahmad ibn Hanbal', 'Encyclopaedia Britannica', $c],
            ]),
            'imam-ahmad-ibn-hanbal' => array_merge($this->seriesRows([6, 8, 9, 10]), [
                ['Manaqib al-Imam Ahmad', 'Ibn al-Jawzi', $f],
                ["Siyar A'lam al-Nubala", 'al-Dhahabi', $f],
                ['Al-Bidaya wa al-Nihaya', 'Ibn Kathir', $f],
                ['Tabaqat al-Hanabilah', "Ibn Abi Ya'la", $f],
                [
                    'Ahmed ibn Hanbal and the Mihna',
                    'Walter M. Patton',
                    'Leiden, 1897. Read the introduction, chapter I and the start of chapter II (to about p. 55); used only to compare with the series.',
                ],
                ['Ahmad ibn Hanbal', 'Encyclopaedia Britannica', $c],
                ['Who Is the Accused? The Interrogation of Ahmad ibn Hanbal', 'Nimrod Hurvitz', $c],
                ['Two Abbasid Trials: Ahmad ibn Hanbal and Hunayn b. Ishaq', 'Michael Cooperson', $c],
                ['Ahmad ibn Hanbal (Wikipedia)', 'Wikipedia contributors', $c],
                ['Musnad Ahmad', 'Sunnah.com', $c],
                ['Ahmad ibn Hanbal, imam des Ahl As-Sunnah', 'Islamonline (French page)', $c],
            ]),
        ];
    }
}
