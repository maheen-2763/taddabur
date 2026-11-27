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
     * Content rule: every page follows one base source (config/scholars.php).
     * Write facts in our own words, word disputed points as "reported", and keep
     * what could not be checked in ScholarClaimCheckSeeder instead of the text.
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
            fn (array $row) => $row + [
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
                    'biography' => "Al-Nu'man ibn Thabit ibn al-Marzuban, known as Abu Hanifa, is the eponym of the Hanafi school of law. The series says he was born in Kufa in 80 AH, the only one of the four imams born in the time of the Companions. It reports that many scholars say he saw the Companion Anas ibn Malik, and others say he saw Abdullah ibn al-Harith at about sixteen, so he may be counted among the Tabi'un. He studied fiqh under Hammad ibn Abi Sulayman for eighteen years and led the circle in Kufa after Hammad's death. His views were formed in a council of jurists rather than alone. He died in prison in 150 AH. The series describes his school as the most widely followed today. Accounts differ on his ancestry, birth year and death; see the Sources tab.",
                    'early_life' => "The series describes him as of Persian origin from Kabul, with a grandfather who embraced Islam in the time of Umar before settling in Kufa. He was an only child in a well-off family, and he worked in his father's clothes shop in Kufa after his father's death. A meeting with the scholar al-Sha'bi, who urged him to turn to knowledge and to scholars, is described as the start of his path. He first took up theological debate and is said to have visited Basra at least 27 times for it, until a question on divorce that he could not answer led him to the circle of Hammad ibn Abi Sulayman.",
                    'trials' => 'The series says Abu Hanifa was invited at least twice to accept the post of judge and declined both times. After the second refusal the Abbasid caliph al-Mansur had him imprisoned, for the first time in his life. Some reports mention 110 lashes. He died in prison in Rajab 150 AH, at about seventy. The series adds that some suggest his food was poisoned, and a footnote says others argue he died free. Other sources name Ibn Hubayra, the governor of Iraq, as the first to press him; see the Sources tab.',
                ],
                'students' => [
                    [
                        'name' => "Abu Yusuf (Ya'qub ibn Ibrahim)",
                        'arabic_name' => 'أبو يوسف يعقوب بن إبراهيم',
                        'description' => 'Served as chief judge during the reign of the caliph Harun al-Rashid.',
                    ],
                    [
                        'name' => 'Muhammad ibn al-Hasan al-Shaybani',
                        'arabic_name' => 'محمد بن الحسن الشيباني',
                        'description' => "A scholar, judge and prolific writer. The series says al-Shafi'i later took a large amount of knowledge from him in Baghdad.",
                    ],
                    [
                        'name' => 'Zufar ibn al-Hudhayl',
                        'arabic_name' => 'زفر بن الهذيل',
                        'description' => 'Named among his students and described as known for qiyas, the use of analogical reasoning.',
                    ],
                    [
                        'name' => 'Abdullah ibn al-Mubarak',
                        'arabic_name' => 'عبد الله بن المبارك',
                        'description' => 'Named among his students. A footnote adds that he also studied with Sufyan al-Thawri and was known for defending the borders of Islam.',
                    ],
                ],
                'works' => [],
                'teachings' => [
                    [
                        'title' => 'A Council of Jurists',
                        'content' => 'The series says his fiqh was formed collectively. He led a council that included Muhammad ibn al-Hasan, Abu Yusuf and other scholars. Each member spoke on a question, sometimes for a month, and only afterwards did he give his own view, after which the settled opinion was recorded.',
                        'order_index' => 1,
                    ],
                    [
                        'title' => "The School of Opinion (Ahl al-Ra'i)",
                        'content' => "The series places him in the Iraqi school that stressed scholarly judgement and reason. It traces this approach from Ibn Mas'ud through Alqama, al-Nakha'i and Hammad ibn Abi Sulayman to Abu Hanifa and then his students.",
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
                    'biography' => "Malik ibn Anas, the eponym of the Maliki school, was born in Madinah in 93 AH and, according to the series, came from a family of Yemeni origin. He is known as the scholar of Madinah and for al-Muwatta, a book of hadith and fiqh. He died in Madinah in 179 AH and was buried in al-Baqi'. The series says he left Madinah only once, for Hajj, and that his school spread across North Africa, from Libya to Mauritania and Sudan, and was once common in Egypt, Basra and the Arabian Peninsula. Accounts differ on some details of his life; see the Sources tab.",
                    'early_life' => "The series says his father urged him toward knowledge after his brother answered a question that he could not, and he then spent seven years with Ibn Hurmuz. His mother is reported to have sent him to Rabi'a to learn manners before knowledge. He also studied with Nafi', the freed servant of Ibn Umar, whose chain from Malik through Nafi' and Ibn Umar to the Prophet ﷺ is called the golden chain, with Ibn Shihab al-Zuhri, and with the seven famous jurists of Madinah. Malik is quoted as saying that he gave rulings only after seventy scholars testified that he was qualified.",
                    'trials' => "The series says Malik was put on trial after a politically charged question: whether the divorce of someone forced into it takes effect. He answered that it does not, a ruling the authorities linked to pledges of allegiance given under pressure. The governor of Madinah, a cousin of the caliph, had him lashed until his arms were dislocated, shaved his head and paraded him on a camel. When the caliph al-Mansur heard that Malik would not retract, he released him. Other sources give the governor's name, the year and the number of lashes; see the Sources tab.",
                ],
                'students' => [
                    [
                        'name' => "Imam al-Shafi'i",
                        'arabic_name' => 'الإمام الشافعي',
                        'description' => "The series says he memorised al-Muwatta and stayed with Malik until Malik's death.",
                    ],
                    [
                        'name' => 'Abd al-Rahman ibn al-Qasim',
                        'arabic_name' => 'عبد الرحمن بن القاسم',
                        'description' => 'An Egyptian student who, the series says, had a chief role in spreading the Maliki school in Morocco, Sudan and al-Andalus, because students from these regions travelled to him in Egypt. The series says he, Asad ibn al-Furat and Sahnun together authored al-Mudawwana, the core text of the school; accounts differ on its authorship, see the Sources tab.',
                    ],
                    [
                        'name' => 'Abdullah ibn Wahb',
                        'arabic_name' => 'عبد الله بن وهب',
                        'description' => 'Named as a celebrated student. The series says he fainted on hearing a narration about the horrors of the Day of Reckoning, fell ill and died.',
                    ],
                ],
                'works' => [
                    [
                        'title' => 'Al-Muwatta',
                        'arabic_title' => 'الموطأ',
                        'description' => "A book of hadith and fiqh that, according to the series, contains 1,720 narrations from the Prophet ﷺ, the Companions and the Tabi'un.",
                    ],
                ],
                'teachings' => [
                    [
                        'title' => 'The School of Hadith (Ahl al-Hadith)',
                        'content' => 'The series places him in the school of hadith that arose in the Arabian Peninsula, centred on Makkah and Madinah. It says this school looked for a ruling in the Quran and Sunnah and then in the narrations of the Companions, and used personal reasoning less because fewer new matters arose there.',
                        'order_index' => 1,
                    ],
                    [
                        'title' => 'Saying I Do Not Know',
                        'content' => 'The series says Malik often answered that he did not know, and gives the example of a man who asked him 48 questions, of which he declined to answer 32.',
                        'order_index' => 2,
                    ],
                    [
                        'title' => 'Not Imposing His Book',
                        'content' => "The series says the caliph al-Mansur wished to hang a copy of al-Muwatta in the Ka'ba and have its rulings imposed across the caliphate. Malik persuaded him not to, arguing that the Companions had carried different parts of the tradition to different lands and that standardising one book could cause disunity.",
                        'order_index' => 3,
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
                    'biography' => "Muhammad ibn Idris al-Shafi'i, the eponym of the Shafi'i school, was born in Gaza in 150 AH, the same year Abu Hanifa died. The series traces his line through al-Abbas, Uthman, Shafi' and al-Sa'ib, and says it meets the Prophet's ﷺ line at Abd Manaf. He studied with Malik in Madinah and, in Baghdad, with Muhammad ibn al-Hasan al-Shaybani, which the series presents as equipping him to reconcile the people of hadith and the people of opinion. He went to Egypt in 199 AH and died there in 204 AH, at the age of 54. Accounts differ on some details; see the Sources tab.",
                    'early_life' => 'The series says his father died when he was two, and his mother Fatimah took him back to Makkah to be raised among his clansmen. She struggled to pay for his schooling until his teacher refused to take fees, and by the age of seven he had memorised the Quran. She then sent him to live with the Bedouin tribe of Hudhayl for about twenty years to master Arabic, poetry and genealogy, and he returned to Makkah having memorised some 10,000 couplets. The series says he borrowed a copy of al-Muwatta and memorised it in nine days, then travelled to Madinah at 12, although other narrations say 20, and stayed with Malik until Malik died. At fifteen, his teacher Muslim ibn Khalid al-Zanji, the mufti of Makkah, is reported to have allowed him to issue fatwas.',
                    'trials' => "The series says that after Malik's death al-Shafi'i returned to Makkah and then served as governor of Najran in Yemen. Nine men who disliked his ethical conduct accused him falsely before the caliph Harun al-Rashid, and in 184 AH he was summoned to Baghdad. The series says his defence convinced the caliph and that the nine accusers were executed. During this visit he met Muhammad ibn al-Hasan al-Shaybani. Other sources differ on the place and date; see the Sources tab.",
                ],
                'students' => [
                    [
                        'name' => 'Ahmad ibn Hanbal',
                        'arabic_name' => 'أحمد بن حنبل',
                        'description' => "The series calls him al-Shafi'i's most recognised student and says he studied with him for many years and prayed for him for around forty years. Britannica says they apparently met only once; see the Sources tab.",
                    ],
                    [
                        'name' => "Al-Rabi' ibn Sulayman al-Muradi",
                        'arabic_name' => 'الربيع بن سليمان المرادي',
                        'description' => "Named as one of his most famous students. The series also quotes him on al-Shafi'i's worship.",
                    ],
                    [
                        'name' => 'Al-Muzani (Ismail ibn Yahya)',
                        'arabic_name' => 'المزني إسماعيل بن يحيى',
                        'description' => "Named as one of his students. The series says he visited al-Shafi'i in his final illness.",
                    ],
                ],
                'works' => [
                    [
                        'title' => 'Al-Risalah',
                        'arabic_title' => 'الرسالة',
                        'description' => 'The series lists it, with al-Umm, among the books that record his newer opinions, written in Egypt. A footnote translates the title as The Message.',
                    ],
                    [
                        'title' => 'Al-Umm',
                        'arabic_title' => 'الأم',
                        'description' => 'The series lists it with al-Risalah among the books of his new school; a footnote translates the title as The Mother. Another reference says some scholars doubt that he composed it himself; see the Sources tab.',
                    ],
                ],
                'teachings' => [
                    [
                        'title' => 'Reconciling Hadith and Opinion',
                        'content' => 'The series describes two schools before him: the people of opinion in Iraq, who stressed scholarly judgement, and the people of hadith in the Arabian Peninsula, who stressed narrations. Having studied with Malik and with al-Shaybani, he is presented as able to reconcile the two.',
                        'order_index' => 1,
                    ],
                    [
                        'title' => 'Old School and New School (al-Qadim and al-Jadid)',
                        'content' => "The series says the books he wrote in Baghdad record his old school, while in Egypt he met new scholars, gained new knowledge and wrote the books of his new school, adjusting some earlier positions and keeping most. It adds that the new school did not cancel the old, but that Shafi'i jurists generally treat the newer opinions as the official position.",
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
                    'biography' => "Ahmad ibn Muhammad ibn Hanbal, the eponym of the Hanbali school, was born in Baghdad in 164 AH and belonged to the Arab tribe of Shayban. He travelled widely for hadith, including to Kufa, Basra, Wasit, Makkah, Madinah, Yemen and Persia, and compiled the Musnad. He married at about forty and, the series says, began teaching at forty. He died on a Friday in Rabi' al-Awwal 241 AH. The series quotes Abu Zur'a al-Razi as saying that he had memorised a million narrations, and a footnote explains that this count includes repeated narrations and statements of the Companions and Tabi'un, with far fewer authentic prophetic narrations. Accounts differ on several details; see the Sources tab.",
                    'early_life' => "The series says his father, a soldier, died when he was a child, and his mother Safiyya bint Maymuna raised him. He memorised the Quran early and, at fifteen, committed himself to seeking knowledge. One of his first teachers was Abu Yusuf, the student of Abu Hanifa, after which he turned toward the hadith circles, studying with Abu Bakr ibn Ayyash, with Hushaym ibn Bashir for four years and with Yazid ibn Harun. He travelled with his friend Yahya ibn Ma'in, and in 198 AH went to Yemen to study under Abd al-Razzaq, working as a porter when his money ran out. He met al-Shafi'i in Makkah.",
                    'trials' => "The series describes a trial over the Mu'tazili doctrine that the Quran was created, which the caliph al-Ma'mun came to impose. Ahmad and his young student Muhammad ibn Nuh were arrested and sent in chains, but al-Ma'mun died on the way. Under the caliph al-Mu'tasim they were summoned to Baghdad again, and Ibn Nuh died during that journey. Ahmad was jailed in Baghdad in Ramadan for about two and a half years, debated the caliph's scholars for three days and was flogged until he lost consciousness before being released. Under al-Wathiq he went into hiding, and the trial ended under al-Mutawakkil. Accounts differ on the length of his imprisonment, the number of lashes and the year the policy ended; see the Sources tab.",
                ],
                'students' => [
                    [
                        'name' => 'Muhammad ibn Nuh',
                        'arabic_name' => 'محمد بن نوح',
                        'description' => "The young student arrested together with Ahmad. The series says he died on the journey to Baghdad under al-Mu'tasim, after urging Ahmad to stay firm.",
                    ],
                    [
                        'name' => 'Abdullah ibn Ahmad ibn Hanbal',
                        'arabic_name' => 'عبد الله بن أحمد بن حنبل',
                        'description' => "Ahmad's son, whom the series quotes on his father's daily worship and on his sayings.",
                    ],
                ],
                'works' => [
                    [
                        'title' => 'Al-Musnad',
                        'arabic_title' => 'المسند',
                        'description' => 'According to the series it contains about 40,000 narrations, chosen from some 750,000 that he collected, and Ibn al-Jawzi is quoted as saying he travelled the world twice to compile it. Other sources give about 30,000 or about 28,000; see the Sources tab.',
                    ],
                ],
                'teachings' => [
                    [
                        'title' => 'Applying What He Narrated',
                        'content' => 'The series says he acted on every hadith he wrote down. For example, he had cupping done and paid the cupper a dinar, and spent three days in a cave, following reports about the Prophet ﷺ.',
                        'order_index' => 1,
                    ],
                    [
                        'title' => 'Caution in Giving Rulings',
                        'content' => 'The series says he would not answer a question when he was unsure, and lists many phrases he used, such as saying that he had not heard anything about it, that he did not issue rulings on it, or that the scholars had differed.',
                        'order_index' => 2,
                    ],
                    [
                        'title' => 'The Quran as the Speech of God',
                        'content' => "During the trial he refused to accept the Mu'tazili doctrine that the Quran was created. The series says that when he was asked what he said about the Quran, he answered that it is the speech of God.",
                        'order_index' => 3,
                    ],
                ],
            ],
        ];
    }
}
