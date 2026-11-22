<?php

namespace Database\Seeders;

use App\Models\Scholar;
use App\Models\ScholarSource;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScholarSourceSeeder extends Seeder
{
    private const NOT_CONSULTED = 'Named in earlier notes; not yet consulted.';

    private const CONSULTED = 'Consulted online for the checks listed under "What we checked".';

    /**
     * New rows start as "pending" and stay that way until a qualified reviewer has
     * checked the claims against the work. Re-running never touches the status of
     * an existing row.
     */
    public function run(): void
    {
        DB::transaction(function () {
            foreach ($this->sources() as $slug => $rows) {
                $scholar = Scholar::where('slug', $slug)->firstOrFail();

                foreach ($rows as [$title, $author, $details]) {
                    ScholarSource::updateOrCreate(
                        ['scholar_id' => $scholar->id, 'title' => $title],
                        ['author' => $author, 'details' => $details]
                    );
                }
            }
        });
    }

    private function sources(): array
    {
        $n = self::NOT_CONSULTED;
        $c = self::CONSULTED;

        return [
            'imam-abu-hanifa' => [
                ["Siyar A'lam al-Nubala", 'al-Dhahabi', $n],
                ['Al-Jawahir al-Mudiyyah', 'Abd al-Qadir al-Qurashi', $n],
                ['Abu Hanifah', 'Encyclopaedia Britannica', $c],
                ['Abu Hanifah (Research Starters)', 'EBSCO', $c],
                ['Abu Hanifa', 'Wikipedia contributors', $c],
            ],
            'imam-malik' => [
                ['Tartib al-Madarik', 'Qadi Iyad', $n],
                ["Siyar A'lam al-Nubala", 'al-Dhahabi', $n],
                ['Malik Ibn Anas', 'Encyclopedia.com', $c],
                ['A brief biography of Imam Malik (answer 119256)', 'IslamQA', $c],
                ['Malik ibn Anas', 'Wikipedia contributors', $c],
                ['Imam Malik profile', 'Arab News', $c],
            ],
            'imam-al-shafii' => [
                ["Manaqib al-Shafi'i", 'al-Bayhaqi', $n],
                ["Siyar A'lam al-Nubala", 'al-Dhahabi', $n],
                ["Shafi'i, al-", 'Encyclopedia.com', $c],
                ['A brief biography of Imam ash-Shafa`i (answer 153652)', 'IslamQA', $c],
                ["Al-Shafi'i", 'Wikipedia contributors', $c],
                ['Imam Shafie: An outstanding scholar of fiqh', 'Arab News', $c],
            ],
            'imam-ahmad-ibn-hanbal' => [
                ['Manaqib al-Imam Ahmad', 'Ibn al-Jawzi', $n],
                ['Tabaqat al-Hanabilah', "Ibn Abi Ya'la", $n],
                [
                    'Ahmed ibn Hanbal and the Mihna',
                    'Walter M. Patton',
                    'Leiden, 1897. Read the introduction, chapter I and the start of chapter II (to about p. 55).',
                ],
                ['Ahmad ibn Hanbal', 'Encyclopaedia Britannica', $c],
                ['Who Is the Accused? The Interrogation of Ahmad ibn Hanbal', 'Nimrod Hurvitz', $c],
                ['Two Abbasid Trials: Ahmad ibn Hanbal and Hunayn b. Ishaq', 'Michael Cooperson', $c],
            ],
        ];
    }
}
