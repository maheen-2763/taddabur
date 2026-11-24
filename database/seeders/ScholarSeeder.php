<?php

namespace Database\Seeders;

use App\Models\Scholar;
use App\Models\ScholarStudent;
use App\Models\ScholarTeaching;
use App\Models\ScholarWork;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ScholarSeeder extends Seeder
{
    /**
     * Content rule: the text below states only what was found in a cited source,
     * and words disputed points as "reported" or "accounts differ". Anything that
     * could not be checked is listed in ScholarClaimCheckSeeder instead.
     * Quotes are not seeded until their wording and source have been checked.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            foreach ($this->imams() as $imam) {
                $scholar = Scholar::updateOrCreate(
                    ['slug' => $imam['slug']],
                    $imam['profile']
                );

                $this->replaceChildren(ScholarStudent::class, $scholar->id, $imam['students'], $now);
                $this->replaceChildren(ScholarWork::class, $scholar->id, $imam['works'], $now);
                $this->replaceChildren(ScholarTeaching::class, $scholar->id, $imam['teachings'], $now);
            }
        });

        $this->call(ScholarSourceSeeder::class);
        $this->call(ScholarClaimCheckSeeder::class);
    }

    private function replaceChildren(string $model, int $scholarId, array $rows, Carbon $now): void
    {
        $model::where('scholar_id', $scholarId)->delete();

        $model::insert(array_map(
            fn(array $row) => $row + [
                'scholar_id' => $scholarId,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $rows
        ));
    }

    private function imams(): array
    {
        return [
            [
                'slug' => 'imam-abu-hanifa',
                'profile' => [
                    'name' => 'Imam Abu Hanifa',
                    'arabic_name' => 'الإمام أبو حنيفة النعمان',
                    'birth_ah' => 80,
                    'death_ah' => 150,
                    'madhab' => 'hanafi',
                    'biography' => "Al-Nu'man ibn Thabit, known as Abu Hanifa, is the eponym of the Hanafi school of law. Most historians place his birth in Kufa, Iraq, in 80 AH (about 699 CE), although other years are also given. Sources differ on his ancestry, and many describe him as being of Persian origin. He studied law in Kufa under Hammad ibn Abi Sulayman and became the leading legal authority there after Hammad's death. He died in 150 AH (767 CE). His legal views were preserved mainly by his students Abu Yusuf and Muhammad al-Shaybani. Some sources count him among the Tabi'un, the generation after the Companions of the Prophet ﷺ.",
                    'early_life' => 'Abu Hanifa was born in Kufa, a major centre of scholarship at the time. His grandfather Zuta is said to have been brought from Kabul as a slave and later freed, after which the family became clients (mawali) of an Arab tribe. Sources report that he studied with Hammad ibn Abi Sulayman for about eighteen years. Some sources also say that he travelled to Mecca and Medina in his youth.',
                    'trials' => 'Abu Hanifa is reported to have declined official posts. The governor of Iraq, Ibn Hubayra, pressed him to accept a post under the Umayyads, and in 763 CE the Abbasid caliph al-Mansur offered him the office of chief judge (qadi al-qudat). He is reported to have refused both and to have died in prison in 150 AH. The cause of his death is not clear, and accounts of his treatment differ.',
                ],
                'students' => [
                    [
                        'name' => "Abu Yusuf (Ya'qub ibn Ibrahim)",
                        'arabic_name' => 'أبو يوسف يعقوب بن إبراهيم',
                        'description' => 'Described as his most famous student. He was appointed chief judge by the caliph Harun al-Rashid.',
                    ],
                    [
                        'name' => 'Muhammad ibn al-Hasan al-Shaybani',
                        'arabic_name' => 'محمد بن الحسن الشيباني',
                        'description' => "Together with Abu Yusuf he preserved Abu Hanifa's legal views. He was also a teacher of al-Shafi'i.",
                    ],
                    [
                        'name' => 'Hammad ibn Abi Hanifa',
                        'arabic_name' => 'حماد بن أبي حنيفة',
                        'description' => 'His son, who is reported to have become a distinguished jurist.',
                    ],
                ],
                'works' => [
                    [
                        'title' => 'Al-Fiqh al-Akbar',
                        'arabic_title' => 'الفقه الأكبر',
                        'description' => 'A theological work credited to Abu Hanifa and listed among the foundational texts of the Hanafi school.',
                    ],
                    [
                        'title' => 'Al-Fiqh al-Absat',
                        'arabic_title' => 'الفقه الأبسط',
                        'description' => 'A work credited to Abu Hanifa and listed among the foundational texts of the Hanafi school.',
                    ],
                ],
                'teachings' => [
                    [
                        'title' => 'Combining the Sources of Law',
                        'content' => 'Britannica describes Abu Hanifa and other jurists of his time as using some combination of the Quran, hadith, local custom and personal reasoning.',
                        'order_index' => 1,
                    ],
                    [
                        'title' => 'Istihsan (Juristic Preference)',
                        'content' => 'Istihsan is listed among the notable ideas associated with Abu Hanifa and the Hanafi school. Detailed accounts of how he applied it were not checked for this page.',
                        'order_index' => 2,
                    ],
                ],
            ],
            [
                'slug' => 'imam-malik',
                'profile' => [
                    'name' => 'Imam Malik',
                    'arabic_name' => 'الإمام مالك بن أنس',
                    'birth_ah' => 93,
                    'death_ah' => 179,
                    'madhab' => 'maliki',
                    'biography' => "Malik ibn Anas, the eponym of the Maliki school, was born in Medina. Most scholars give 93 AH (about 711 CE), while one reference gives a range from 708 to 715 CE. He spent most of his life in Medina and died there in 179 AH (795 CE). He is best known for al-Muwatta, one of the earliest surviving Muslim legal works. Al-Shafi'i and Muhammad al-Shaybani are counted among his students.",
                    'early_life' => "Malik's family came originally from Yemen and had settled in Medina. He studied with scholars of Medina, among them Nafi', the freed slave of Abdullah ibn Umar, Ibn Shihab al-Zuhri and Rabi'a ibn Abi Abd al-Rahman. Malik is reported to have said that he began to teach only after seventy scholars had declared him qualified.",
                    'trials' => "Malik is reported to have been flogged by the governor Ja'far ibn Sulayman in about 146 or 147 AH, reportedly after he taught that a divorce pronounced under compulsion is not valid. Reports give between 40 and 70 lashes. Some accounts link the incident to the political question of pledges of allegiance given under duress.",
                ],
                'students' => [
                    [
                        'name' => "Imam al-Shafi'i",
                        'arabic_name' => 'الإمام الشافعي',
                        'description' => "Founder of the Shafi'i school. Sources list Malik among his teachers.",
                    ],
                    [
                        'name' => 'Abd al-Rahman ibn al-Qasim',
                        'arabic_name' => 'عبد الرحمن بن القاسم',
                        'description' => 'An Egyptian student of Malik. Sahnun, the compiler of the Mudawwana, was his student.',
                    ],
                    [
                        'name' => 'Yahya ibn Yahya al-Laythi',
                        'arabic_name' => 'يحيى بن يحيى الليثي',
                        'description' => 'His recension of al-Muwatta is described as the most influential of its fifteen known recensions.',
                    ],
                ],
                'works' => [
                    [
                        'title' => 'Al-Muwatta',
                        'arabic_title' => 'الموطأ',
                        'description' => 'One of the earliest surviving Muslim legal works. It survives in several recensions, and the best known is that of Yahya ibn Yahya al-Laythi.',
                    ],
                ],
                'teachings' => [
                    [
                        'title' => 'Sources of Law',
                        'content' => 'Britannica describes Malik among the jurists of his time who used some combination of local custom, personal reasoning, the Quran and hadith. Details of his method were not checked for this page.',
                        'order_index' => 1,
                    ],
                ],
            ],
            [
                'slug' => 'imam-al-shafii',
                'profile' => [
                    'name' => "Imam al-Shafi'i",
                    'arabic_name' => 'الإمام محمد بن إدريس الشافعي',
                    'birth_ah' => 150,
                    'death_ah' => 204,
                    'madhab' => 'shafi_i',
                    'biography' => "Muhammad ibn Idris al-Shafi'i, the eponym of the Shafi'i school, was born in 150 AH (767 CE). Most historians say he was born in Gaza, while some say Ashkelon. He belonged to the Quraysh, from the clan of Banu al-Muttalib. He studied with Malik ibn Anas and with Muhammad al-Shaybani, and he died in Fustat, Egypt, in 204 AH (820 CE). His writings are widely seen as opening a new phase in the development of Islamic legal theory.",
                    'early_life' => 'His father died when he was an infant, and his mother raised him in Mecca in modest circumstances. Tradition says that he memorized the Quran by the age of seven and al-Muwatta by the age of ten. He spent time among the Hudhayl tribe, where he learned Arabic poetry and language.',
                    'trials' => "While in Yemen, al-Shafi'i was accused of supporting an Alid rising and was taken in chains to the caliph Harun al-Rashid. Accounts say that his defence persuaded the caliph to release him. Sources differ on the date and place: one gives 184 AH and Jazan, while others give 803 CE and Najran.",
                ],
                'students' => [
                    [
                        'name' => 'Ahmad ibn Hanbal',
                        'arabic_name' => 'أحمد بن حنبل',
                        'description' => "Later founded the Hanbali school. Sources disagree on how closely he studied with al-Shafi'i: some say he studied law with him, while Britannica says they apparently met only once.",
                    ],
                    [
                        'name' => 'Al-Muzani (Ismail ibn Yahya)',
                        'arabic_name' => 'المزني إسماعيل بن يحيى',
                        'description' => "Listed among al-Shafi'i's students.",
                    ],
                    [
                        'name' => "Al-Rabi' ibn Sulayman al-Muradi",
                        'arabic_name' => 'الربيع بن سليمان المرادي',
                        'description' => "Narrated the works that al-Shafi'i revised in Egypt. He died in 270 AH.",
                    ],
                ],
                'works' => [
                    [
                        'title' => 'Al-Risalah',
                        'arabic_title' => 'الرسالة',
                        'description' => 'A treatise on legal methodology, listed among his best-known works.',
                    ],
                    [
                        'title' => 'Al-Umm',
                        'arabic_title' => 'الأم',
                        'description' => 'A large work on Shafi\'i law. It reached us through his students in Egypt, and some scholars doubt that he composed it himself.',
                    ],
                ],
                'teachings' => [
                    [
                        'title' => 'Islamic Legal Theory (Usul al-Fiqh)',
                        'content' => 'His writings are widely seen as opening a new phase in the development of Islamic legal theory.',
                        'order_index' => 1,
                    ],
                    [
                        'title' => 'Old School and New School (al-Qadim and al-Jadid)',
                        'content' => "After arriving in Egypt in 199 AH, al-Shafi'i revised some of his earlier views. His revised works, narrated by al-Rabi' al-Muradi, are associated with his 'New School' (al-Jadid), while his earlier views are called the 'Old School' (al-Qadim).",
                        'order_index' => 2,
                    ],
                ],
            ],
            [
                'slug' => 'imam-ahmad-ibn-hanbal',
                'profile' => [
                    'name' => 'Imam Ahmad ibn Hanbal',
                    'arabic_name' => 'الإمام أحمد بن محمد بن حنبل',
                    'birth_ah' => 164,
                    'death_ah' => 241,
                    'madhab' => 'hanbali',
                    'biography' => 'Ahmad ibn Muhammad ibn Hanbal, the eponym of the Hanbali school, was born in Baghdad in 164 AH (780 CE) and died there in 241 AH (855 CE). His parents are reported to have come from Khorasan, and some historians say he was born in Merv, although Baghdad is the most accepted view. He travelled widely to study hadith, including to Kufa, Basra, Mecca, Medina, Yemen, Syria and Mesopotamia. His Musnad is a large hadith collection: older accounts give about 30,000 narrations, and the count varies by edition. It survives in the form edited by his son Abdullah, who added narrations of his own.',
                    'early_life' => 'Ahmad\'s father died when he was an infant, and his mother raised him. He began to study hadith at the age of fifteen.',
                    'trials' => "The Mihna (inquisition) is dated 218-234 AH. The caliph al-Ma'mun and his successors enforced the Mu'tazili doctrine that the Quran was created. Ahmad refused to accept it and, under the caliph al-Mu'tasim, was flogged in the palace courtyard. Sunni accounts say he never gave way, although some non-Sunni authors claimed otherwise. The caliph al-Mutawakkil later revoked the decree. Accounts differ on the length of his imprisonment, the number of lashes and the exact year the policy ended.",
                ],
                'students' => [
                    [
                        'name' => 'Al-Bukhari (Muhammad ibn Ismail)',
                        'arabic_name' => 'البخاري محمد بن إسماعيل',
                        'description' => 'Compiler of Sahih al-Bukhari. Patton lists him among those who heard hadith from Ahmad.',
                    ],
                    [
                        'name' => 'Muslim ibn al-Hajjaj',
                        'arabic_name' => 'مسلم بن الحجاج',
                        'description' => 'Compiler of Sahih Muslim. Patton lists him among those who heard hadith from Ahmad.',
                    ],
                    [
                        'name' => 'Salih ibn Ahmad ibn Hanbal',
                        'arabic_name' => 'صالح بن أحمد بن حنبل',
                        'description' => "Ahmad's son. Patton lists him among his pupils, and Britannica says he was closely associated with his father's intellectual work.",
                    ],
                    [
                        'name' => 'Abdullah ibn Ahmad ibn Hanbal',
                        'arabic_name' => 'عبد الله بن أحمد بن حنبل',
                        'description' => "Ahmad's son, who edited the Musnad and added narrations of his own.",
                    ],
                ],
                'works' => [
                    [
                        'title' => 'Al-Musnad',
                        'arabic_title' => 'المسند',
                        'description' => 'A large hadith collection. Older accounts give about 30,000 narrations, and the count varies by edition. It survives in the form edited by his son Abdullah.',
                    ],
                ],
                'teachings' => [
                    [
                        'title' => 'Hadith as a Basis for Law',
                        'content' => 'Britannica reports that Ahmad treated the Traditions of the Prophet as a sound basis for argument in law and religion, and it describes the Hanbali school as the most traditional of the four Sunni schools.',
                        'order_index' => 1,
                    ],
                    [
                        'title' => 'The Quran and the Mihna',
                        'content' => "During the Mihna, Ahmad refused to accept the Mu'tazili doctrine that the Quran was created.",
                        'order_index' => 2,
                    ],
                ],
            ],
        ];
    }
}
