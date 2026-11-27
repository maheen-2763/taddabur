<?php

namespace Database\Seeders;

use App\Models\Scholar;
use App\Models\ScholarClaimCheck;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScholarClaimCheckSeeder extends Seeder
{
    /**
     * Seeder-owned data: rows are replaced on every run.
     * found      = the passage was read in the base series (shows what it says only).
     * differs    = the base series and another source disagree, or the series disagrees with itself.
     * unverified = could not be checked; such claims are not stated on the page.
     * Row format: [result, claim, source_ref].
     */
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            foreach ($this->checks() as $slug => $rows) {
                $scholar = Scholar::where('slug', $slug)->firstOrFail();

                ScholarClaimCheck::where('scholar_id', $scholar->id)->delete();

                ScholarClaimCheck::insert(array_map(
                    fn(array $row) => [
                        'scholar_id' => $scholar->id,
                        'result' => $row[0],
                        'claim' => $row[1],
                        'source_ref' => $row[2],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    $rows
                ));
            }
        });
    }

    private function checks(): array
    {
        $s = 'Islam21c Four Imams series';
        $names = 'Arabic spellings of names were taken from earlier drafts and were not checked. Quotes are not shown because their wording and sources were not checked.';

        return [
            'imam-abu-hanifa' => [
                ['found', 'Born in Kufa in 80 AH, the only one of the four imams born in the time of the Companions, as an only child in an affluent family.', "{$s}, Part 1"],
                ['found', "His name was al-Nu'man ibn Thabit ibn al-Marzuban; he was of Persian origin from Kabul, and his grandfather embraced Islam in the time of Umar before moving to Kufa.", "{$s}, Part 1"],
                ['found', "Many report that he saw the Companion Anas ibn Malik, and others that he saw Abdullah ibn al-Harith at about sixteen, so he may be counted among the Tabi'un.", "{$s}, Part 1 (fn 7: Tabyid al-Sahifa; fn 8: Manazil al-A'imma al-Arba'a)"],
                ['found', 'His father had a clothes shop in Kufa where he worked after his father died.', "{$s}, Part 1"],
                ['found', "The scholar al-Sha'bi urged him to turn to knowledge and to scholars, which began his path.", "{$s}, Part 1 (fn 13: Abu Hanifa by Muhammad Abu Zahra; fn 14: 'Uqud al-Juman)"],
                ['found', 'He first engaged in theological debate, visiting Basra at least 27 times, then switched to fiqh under Hammad ibn Abi Sulayman after a question on divorce that he could not answer; he stayed with Hammad for eighteen years and succeeded him.', "{$s}, Part 2 (fn 2: Tarikh Baghdad; fn 3: Siyar A'lam al-Nubala)"],
                ['found', 'His fiqh was formed in a council of jurists in which each question was debated, sometimes for a month, before his own view was given and recorded.', "{$s}, Part 2"],
                ['found', 'Abu Yusuf served as chief judge under Harun al-Rashid, and the series also names al-Shaybani, Zufar and Abdullah ibn al-Mubarak among his students.', "{$s}, Part 2"],
                ['found', "The Ahl al-Ra'i approach passed from Ibn Mas'ud through al-Aswad, Masruq, Alqama, al-Nakha'i and Hammad to Abu Hanifa.", "{$s}, Part 6"],
                ['found', 'He was invited at least twice to accept the post of judge and declined; after the second refusal al-Mansur imprisoned him, and he died in prison in Rajab 150 AH at about seventy.', "{$s}, Part 2 (fn 28: a note that others say he died free)"],
                ['found', 'The series describes his school as the most widely followed today, by over half of the Muslim community.', "{$s}, Part 2"],
                ['found', 'The series says few books can be directly attributed to him and that his students carried his school forward.', "{$s}, Part 2"],
                ['differs', 'Ancestry: the series says his grandfather al-Marzuban embraced Islam under Umar, while Wikipedia and EBSCO say his grandfather Zuta was brought from Kabul as a slave and freed; another account says he came from the Arab tribe of al-Azd.', "{$s}, Part 1; Wikipedia, 'Abu Hanifa'; EBSCO Research Starters, 'Abu Hanifah'"],
                ['differs', 'Birth year: the series gives 80 AH; Wikipedia says 80 AH is the most common date but also lists 77, 70 and 61 AH.', "{$s}, Part 1; Wikipedia, 'Abu Hanifa'"],
                ['differs', 'His death: the series says some reports mention 110 lashes, some suggest poison and others say he died free; Wikipedia says the cause of death is unclear, and an older encyclopedia treats the story of his beating in prison as a later tradition.', "{$s}, Part 2 (fn 28); Wikipedia, 'Abu Hanifa'; Encyclopaedia Britannica (1911 text via wehd.com)"],
                ['differs', "The first offer: Wikishia says Ibn Hubayra, governor of Iraq under the Umayyads, pressed him to accept a post, and Wikipedia dates al-Mansur's offer of chief judge to 763 CE; the series names neither.", "Wikishia, 'Abu Hanifa'; Wikipedia, 'Abu Hanifa'; {$s}, Part 2"],
                ['differs', 'Works: the series names no books, while Wikipedia credits al-Fiqh al-Akbar and al-Fiqh al-Absat to him and lists them among the foundational Hanafi texts.', "{$s}, Part 2; Wikipedia, 'Hanafi school'"],
                ['unverified', 'The series says over half of the Muslim community follows his school; this was not compared with another source.', null],
                ['unverified', "How he applied qiyas and istihsan was not checked, so the Methodology tab only describes his council and the Ahl al-Ra'i lineage. The full name Zufar ibn al-Hudhayl comes from an earlier draft; the series says only Zufar.", null],
                ['unverified', $names, null],
            ],
            'imam-malik' => [
                ['found', 'Born in Madinah in 93 AH to a family of Yemeni origin.', "{$s}, Part 3"],
                ['found', "Died in 179 AH in Madinah and was buried in al-Baqi'; he left Madinah only once, for Hajj..", "{$s}, Part 4"],
                ['found', 'The Maliki school spread across North Africa from Libya to Mauritania and Sudan, and was once common in Egypt, Basra and the Arabian Peninsula.', "{$s}, Part 4"],
                ['found', 'His father urged him toward knowledge after his brother answered a question that he could not, and he spent seven years with Ibn Hurmuz.', "{$s}, Part 3 (fn 1: Tartib al-Madarik)"],
                ['found', "His mother sent him to Rabi'a to learn manners before knowledge.", "{$s}, Part 3 (fn 2: Al-Dibaj al-Mudhahhab)"],
                ['found', 'He studied with Nafi\' (the golden chain from Malik through Nafi\' and Ibn Umar), Ibn Shihab al-Zuhri and the seven famous jurists of Madinah.', "{$s}, Part 3 (fn 7-8: Tartib al-Madarik)"],
                ['found', 'He is quoted as saying that he gave rulings only after seventy scholars testified that he was qualified.', "{$s}, Part 3 (fn 9: Hilyat al-Awliya)"],
                ['found', 'A question on whether the divorce of someone forced into it takes effect led to his trial; the governor of Madinah, a cousin of the caliph, had him lashed, shaved his head and paraded him on a camel, and al-Mansur released him.', "{$s}, Part 4"],
                ['found', "Al-Muwatta contains 1,720 narrations from the Prophet ﷺ, the Companions and the Tabi'un.", "{$s}, Part 3"],
                ['found', "Al-Shafi'i memorised al-Muwatta and stayed with him until his death; Ibn al-Qasim helped spread the school in Morocco, Sudan and al-Andalus; Ibn Wahb is named as a celebrated student.", "{$s}, Part 3; {$s}, Part 5"],
                ['found', 'Ibn al-Qasim, Asad ibn al-Furat and Sahnun together authored al-Mudawwana, the core text of the school.', "{$s}, Part 3"],
                ['found', 'He often said he did not know, declining 32 of 48 questions put by one man.', "{$s}, Part 4 (fn 4: Al-Intiqa)"],
                ['found', 'Al-Mansur wished to hang a copy of al-Muwatta in the Ka\'ba and impose it; Malik persuaded him not to.', "{$s}, Part 4"],
                ['found', 'His approach belonged to the school of hadith that arose in the Arabian Peninsula, which looked to the narrations of the Companions when the Quran and Sunnah gave no text.', "{$s}, Part 6"],
                ['differs', 'The CE date: the series gives 703 CE for 93 AH and says he died at 85, but 703 CE does not match 93 AH or that age; Wikipedia gives about 711 CE, Encyclopedia.com a range of 708 to 715 CE, and the 2024 print edition by the same author gives 711 CE. The app shows AH only.', "{$s}, Parts 3-4; The Four Imams (Islamic Foundation, 2024), sample pages; Wikipedia, 'Malik ibn Anas'; Encyclopedia.com, 'Malik Ibn Anas'"],
                ['differs', 'Life in Madinah: the series says he spent his entire life there, leaving only once for Hajj, while Encyclopedia.com says he spent most of his life there.', "{$s}, Part 4; Encyclopedia.com, 'Malik Ibn Anas'"],
                ['differs', 'Age of teaching: the series says he could teach at eleven and issue rulings at twenty-one, yet also quotes him saying that he gave rulings only after seventy scholars testified; the page uses only the second statement.', "{$s}, Part 3"],
                ['differs', "The trial: the series places it in al-Mansur's reign with an unnamed governor and gives no year or number of lashes, while IslamQA gives 146 AH and names Ja'far ibn Sulayman, and a blog gives 147 AH and 40 to 70 lashes.", "{$s}, Part 4; IslamQA, answer 119256; 'The Persecution of Imam Malik' (rahsiasufi.blogspot.com, a blog)"],
                ['differs', 'The Mudawwana: the series says Ibn al-Qasim, Asad ibn al-Furat and Sahnun together authored it, while Encyclopedia.com calls it the Mudawwana of Sahnun, a student of Ibn al-Qasim.', "{$s}, Part 3; Encyclopedia.com, 'Malik Ibn Anas'"],
                ['differs', "When al-Shafi'i memorised al-Muwatta: Part 3 says at seventeen, while Part 5 says he memorised it in nine days before travelling to Madinah at 12 (other narrations say 20); Wikipedia says tradition has him memorising it by ten.", "{$s}, Parts 3 and 5; Wikipedia, 'Al-Shafi'i'"],
                ['unverified', 'The spread of the school in North Africa and elsewhere, and the figure of over 1,300 students, were not compared with another source.', null],
                ['unverified', 'His legal method beyond the Arabian Peninsula hadith lineage, such as the practice of Madinah, was not checked.', null],
                ['unverified', $names, null],
            ],
            'imam-al-shafii' => [
                ['found', 'Born in Gaza in 150 AH, the same year Abu Hanifa died.', "{$s}, Part 5"],
                ['found', "His line runs through al-Abbas, Uthman, Shafi' and al-Sa'ib and meets the Prophet ﷺ's line at Abd Manaf.", "{$s}, Part 5"],
                ['found', 'His father died when he was two, and his mother took him back to Makkah to be raised among his clansmen.', "{$s}, Part 5"],
                ['found', 'His teacher stopped taking fees, and he memorised the Quran by seven.', "{$s}, Part 5 (fn 2: Tarikh Dimashq)"],
                ['found', 'He spent about twenty years with the Hudhayl tribe and returned to Makkah having memorised some 10,000 couplets.', "{$s}, Part 5"],
                ['found', 'He memorised al-Muwatta in nine days, went to Madinah at 12 (other narrations say 20) and stayed with Malik until his death.', "{$s}, Part 5"],
                ['found', 'At fifteen, Muslim ibn Khalid al-Zanji, the mufti of Makkah, allowed him to issue fatwas.', "{$s}, Part 6 (fn 3: Wafayat al-A'yan)"],
                ['found', "After Malik's death he served as governor of Najran; nine men accused him falsely, he was summoned to Baghdad in 184 AH, his defence convinced the caliph and the accusers were executed.", "{$s}, Part 6"],
                ['found', 'In Baghdad he met Muhammad ibn al-Hasan al-Shaybani and took a large amount of knowledge from him.', "{$s}, Part 6 (fn 1: Siyar A'lam al-Nubala)"],
                ['found', 'The series presents him as able to reconcile the people of hadith and the people of opinion.', "{$s}, Part 6"],
                ['found', 'His Baghdad books record the old school and his Egyptian books the new school; the new school did not cancel the old, and al-Risalah and al-Umm are named among the new books.', "{$s}, Part 6 (fn 2)"],
                ['found', 'He left for Egypt in 199 AH and died there on the last night of Rajab 204 AH at the age of 54.', "{$s}, Part 7"],
                ['found', "Ahmad ibn Hanbal is called his most recognised student, who studied with him for many years and prayed for him for around forty years; al-Rabi' and al-Muzani are also named as students.", "{$s}, Parts 6-7"],
                ['differs', 'Birthplace: the series says Gaza, while IslamQA and Encyclopedia.com note that some say Ashkelon.', "{$s}, Part 5; IslamQA, answer 153652; Encyclopedia.com, 'Shafi'i, al-'"],
                ['differs', 'The Yemen episode: the series says Najran and 184 AH, Arab News says Jazan and 184 AH, and Wikipedia says Najran and 803 CE.', "{$s}, Part 6; Arab News (arabnews.com/news/578786); Wikipedia, 'Al-Shafi'i'"],
                ['differs', 'Time with the Hudhayl tribe: the series says about twenty years, while a Wikishia draft page says seventeen.', "{$s}, Part 5; Wikishia, 'Muhammad b. Idris al-Shafi'i' (draft)"],
                ['differs', 'His link with Ahmad ibn Hanbal: the series says Ahmad studied with him for many years, while Britannica says they apparently met only once.', "{$s}, Part 6; Encyclopaedia Britannica, 'Ahmad ibn Hanbal'"],
                ['differs', 'Al-Umm: the series lists it among his Egyptian books, while Encyclopedia.com says some scholars doubt he composed it himself and that the surviving books came through his students in Egypt.', "{$s}, Part 6; Encyclopedia.com, 'Shafi'i, al-'"],
                ['differs', "When al-Shafi'i memorised al-Muwatta: Part 3 says at seventeen, while Part 5 says he memorised it in nine days before travelling to Madinah at 12 (other narrations say 20); Wikipedia says tradition has him memorising it by ten.", "{$s}, Parts 3 and 5; Wikipedia, 'Al-Shafi'i'"],
                ['unverified', "His lineage through Shafi' and al-Sa'ib was not compared with another source.", null],
                ['unverified', 'That his studies in the Arabian Peninsula and in Iraq let him reconcile the two schools is the series\' own assessment and was not compared with another source.', null],
                ['unverified', $names, null],
            ],
            'imam-ahmad-ibn-hanbal' => [
                ['found', 'Born in Baghdad in 164 AH, of the Arab tribe of Shayban.', "{$s}, Part 8"],
                ['found', 'His father, a soldier, died when he was a child, and his mother Safiyya bint Maymuna raised him.', "{$s}, Part 8"],
                ['found', 'He memorised the Quran early and committed himself to knowledge at fifteen.', "{$s}, Part 8"],
                ['found', 'His teachers included Abu Yusuf, Abu Bakr ibn Ayyash, Hushaym ibn Bashir (four years) and Yazid ibn Harun.', "{$s}, Part 8 (fn 2: a note on Abu Yusuf; fn 3: Manaqib Ahmad b. Hanbal)"],
                ['found', 'He travelled to Kufa, Basra, Wasit, Makkah, Madinah, Yemen and Persia, among other places.', "{$s}, Part 8"],
                ['found', "In 198 AH he went to Yemen to study under Abd al-Razzaq with his friend Yahya ibn Ma'in and worked as a porter when his money ran out.", "{$s}, Part 8"],
                ['found', "He met al-Shafi'i in Makkah, and the series says he studied with him for many years.", "{$s}, Part 8; {$s}, Part 6"],
                ['found', 'The Musnad has about 40,000 narrations chosen from some 750,000, and Ibn al-Jawzi says he travelled the world twice to compile it.', "{$s}, Part 8 (fn 5: Sayd al-Khatir)"],
                ['found', "Abu Zur'a al-Razi says he memorised a million narrations; a footnote says this includes repeated narrations and statements of the Companions and Tabi'un, with far fewer authentic prophetic narrations.", "{$s}, Part 8 (fn 7: I'lam al-Muwaqqi'in; fn 8: a note citing al-Dhahabi and al-Nawawi)"],
                ['found', 'He married at about forty and began teaching at forty.', "{$s}, Part 8; {$s}, Part 9"],
                ['found', 'He acted on every hadith he wrote down and declined to answer when unsure, using many stock phrases.', "{$s}, Part 9 (fn 2: Siyar A'lam al-Nubala)"],
                ['found', "The trial: al-Ma'mun's decree, the arrest with Muhammad ibn Nuh, al-Ma'mun's death on the way, about two and a half years in Baghdad under al-Mu'tasim, a three-day debate, flogging until unconscious, release, hiding under al-Wathiq and the end of the trial under al-Mutawakkil.", "{$s}, Part 9"],
                ['found', "He died on a Friday forenoon in Rabi' al-Awwal 241 AH, and the series reports funeral estimates of 800,000 to 2.5 million people.", "{$s}, Part 10"],
                ['found', 'Muhammad ibn Nuh is named as his young student, and his son Abdullah as a narrator of reports about him.', "{$s}, Parts 9-10"],
                ['differs', "Whether he studied law with al-Shafi'i: the series and Patton say he did, while Britannica says they apparently met only once.", "{$s}, Part 6; Patton, Ahmed ibn Hanbal and the Mihna (1897), p. 13; Encyclopaedia Britannica, 'Ahmad ibn Hanbal'"],
                ['differs', 'Place of birth: the series says Baghdad, while Wikipedia notes that some historians say Merv.', "{$s}, Part 8; Wikipedia, 'Ahmad ibn Hanbal'"],
                ['differs', 'Size of the Musnad: the series says about 40,000 narrations, Patton says about 30,000 (some accounts 40,000), and a collection page on Sunnah.com counts 28,199.', "{$s}, Part 8; Patton (1897), p. 19; Sunnah.com, Musnad Ahmad"],
                ['differs', 'Number of narrations memorised: the series quotes a million, while Patton gives 700,000 to 750,000 as the pool the Musnad was chosen from.', "{$s}, Part 8; Patton (1897), p. 19"],
                ['differs', 'When the trial ended: the series says it ended under al-Mutawakkil without a year, Patton dates the Mihna to 218-234 AH, and another researcher says it probably ended between 234 and 237 AH.', "{$s}, Part 9; Patton (1897), p. 1; Hurvitz, 'Who Is the Accused? The Interrogation of Ahmad ibn Hanbal'"],
                ['differs', 'Whether he held firm: the series and Sunni accounts say he never gave way, while some non-Sunni authors claimed he did.', "{$s}, Part 9; Hurvitz, 'Who Is the Accused? The Interrogation of Ahmad ibn Hanbal'"],
                ['differs', 'Imprisonment and lashes: the series says about two and a half years, a popular Q&A site mentions 28 months and 34 lashes, and an academic study notes that later sources embellished the story.', "{$s}, Part 9; IslamQA.org (Hanafi section); Cooperson, 'Two Abbasid Trials: Ahmad ibn Hanbal and Hunayn b. Ishaq'"],
                ['differs', "Imprisonment under al-Ma'mun: Wikipedia says throughout his reign, while the series and Britannica say the caliph died before the trial.", "Wikipedia, 'Ahmad ibn Hanbal'; {$s}, Part 9; Encyclopaedia Britannica, 'Ahmad ibn Hanbal'"],
                ['differs', 'Students: the series names Muhammad ibn Nuh and his son Abdullah, while Patton lists al-Bukhari, Muslim, Salih and Abdullah among those who heard hadith from him.', "{$s}, Parts 9-10; Patton (1897), p. 26"],
                ['differs', "Date of death: the series says a Friday in Rabi' al-Awwal 241 AH and Wikipedia says 12 Rabi' al-Awwal (2 August 855), while Islamonline's French page says 12 Rabi' al-Thani (30 August 855).", "{$s}, Part 10; Wikipedia, 'Ahmad ibn Hanbal'; Islamonline (islamonline.net/fr), 'Ahmad ibn Hanbal, imam des Ahl As-Sunnah'"],
                ['differs', 'Funeral size: the series gives estimates of 800,000, 1.3 million and 2.5 million people, while Wikipedia says 800,000 men and 60,000 women.', "{$s}, Part 10; Wikipedia, 'Ahmad ibn Hanbal'"],
                ['differs', "His father: the series says Ahmad was orphaned as a child after his father fell on the battlefield in his thirties, while Islamonline's French page says his father died before he was born.", "{$s}, Part 8; Islamonline (islamonline.net/fr), 'Ahmad ibn Hanbal, imam des Ahl As-Sunnah'"],
                ['unverified', 'That Abu Yusuf was one of his first teachers was not compared with another source.', null],
                ['unverified', $names, null],
            ],
        ];
    }
}
