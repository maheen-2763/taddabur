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
     * found      = the passage was read in the cited work (shows what the source says only).
     * differs    = the sources we found disagree.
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
                    fn (array $row) => [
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
        $p = 'Patton, Ahmed ibn Hanbal and the Mihna (1897)';
        $hurvitz = "Hurvitz, 'Who Is the Accused? The Interrogation of Ahmad ibn Hanbal'";
        $britHanbal = "Encyclopaedia Britannica, 'Ahmad ibn Hanbal'";
        $wikiHanbal = "Wikipedia, 'Ahmad ibn Hanbal'";

        return [
            'imam-abu-hanifa' => [
                ['found', 'Born in Kufa in 80 AH (about 699 CE) according to most historians; died in 150 AH (767 CE).', "Encyclopaedia Britannica, 'Abu Hanifah'; Wikipedia, 'Abu Hanifa'"],
                ['found', "Studied law with Hammad ibn Abi Sulayman for about eighteen years and became the leading legal authority in Kufa after Hammad's death.", "EBSCO Research Starters, 'Abu Hanifah'"],
                ['found', 'His grandfather Zuta is said to have been brought from Kabul as a slave and freed, after which the family became clients of an Arab tribe.', "Wikipedia, 'Abu Hanifa'; EBSCO Research Starters, 'Abu Hanifah'"],
                ['found', "Abu Yusuf became chief judge under Harun al-Rashid, and al-Shaybani was a teacher of al-Shafi'i.", "Wikipedia, 'Abu Hanifa'"],
                ['found', 'Al-Fiqh al-Akbar and al-Fiqh al-Absat are credited to him and listed among the foundational Hanafi texts.', "Wikipedia, 'Hanafi school'"],
                ['found', 'The Abbasid caliph al-Mansur offered him the post of chief judge in 763 CE; he declined and died in prison in 150 AH, with the cause of death unclear.', "Wikipedia, 'Abu Hanifa'"],
                ['found', 'Ibn Hubayra, governor of Iraq under the Umayyads, pressed him to accept an official post, which he rejected.', "Wikishia, 'Abu Hanifa'"],
                ['found', 'Jurists of his time, including Abu Hanifa and Malik, are described as combining the Quran, hadith, local custom and personal reasoning.', "Encyclopaedia Britannica, 'Islamic world' (Shari'ah section)"],
                ['differs', 'Ancestry: many sources describe him as of Persian origin, while another account says he descended from the Arab tribe of al-Azd.', "Wikipedia, 'Abu Hanifa' (two passages)"],
                ['differs', 'Birth year: 80 AH is the most common date, but 77, 70 and 61 AH are also given.', "Wikipedia, 'Abu Hanifa'"],
                ['differs', 'His death in prison: one source says the cause is unclear and that some said he was poisoned, while an older encyclopedia treats the story of his beating in prison as a later tradition.', "Wikipedia, 'Abu Hanifa'; Encyclopaedia Britannica (1911 text via wehd.com)"],
                ['unverified', 'That he was a silk merchant, that he completed the Quran thousands of times, and that al-Sha\'bi encouraged his studies were not found in the sources we read, so they are not included.', null],
                ['unverified', 'Zufar ibn al-Hudhayl as a student, Kitab al-Kharaj, and al-Musnad as a work compiled by Abu Yusuf were not checked and are not included.', null],
                ['unverified', 'How he applied istihsan and qiyas, and the claim that the Hanafi school is the most widely followed, were not checked.', null],
                ['unverified', 'Arabic spellings of names were taken from an earlier draft and were not checked. Quotes are not shown because their wording and sources were not checked.', null],
            ],
            'imam-malik' => [
                ['found', 'Born in Medina, most scholars say in 93 AH; died in Medina in 179 AH (795 CE).', "IslamQA, 'A brief biography of Imam Malik' (answer 119256); Wikipedia, 'Malik ibn Anas'"],
                ['found', 'One reference places his birth between 708 and 715 CE and says he spent most of his life in Medina.', "Encyclopedia.com, 'Malik Ibn Anas'"],
                ['found', 'His family was originally from Yemen and settled in Medina.', 'Arab News (arabnews.com/node/412526)'],
                ['found', "Nafi', the freed slave of Ibn Umar, was his main teacher; he also studied with al-Zuhri and Rabi'a ibn Abi Abd al-Rahman.", "Wikipedia, 'Malik ibn Anas'"],
                ['found', 'He is reported to have said that he began to teach only after seventy teachers confirmed he was qualified.', 'Arab News (arabnews.com/node/412526)'],
                ['found', 'Al-Muwatta is among the earliest surviving Muslim legal works and has fifteen known recensions; the one by Yahya ibn Yahya al-Laythi is the most influential.', "Encyclopedia.com, 'Malik Ibn Anas'; Wikipedia, 'Malik ibn Anas'"],
                ['found', 'Sahnun, compiler of the Mudawwana, was a student of Ibn al-Qasim, who was a student of Malik.', "Encyclopedia.com, 'Malik Ibn Anas'"],
                ['found', "Al-Shafi'i and Muhammad al-Shaybani are counted among his students.", "Wikipedia, 'Malik ibn Anas'"],
                ['found', 'Jurists of his time, including Abu Hanifa and Malik, are described as combining the Quran, hadith, local custom and personal reasoning.', "Encyclopaedia Britannica, 'Islamic world' (Shari'ah section)"],
                ['differs', 'Year of the flogging: 146 AH in one source and 147 AH in another; the 148 AH date in the earlier draft was not found.', "IslamQA, answer 119256; 'The Persecution of Imam Malik' (rahsiasufi.blogspot.com, a blog)"],
                ['differs', 'Number of lashes and reason: one account gives 70 lashes and another at least 40; one source links it to divorce under compulsion, another to pledges of allegiance given under duress.', "IslamQA, answer 119256; 'The Persecution of Imam Malik' (rahsiasufi.blogspot.com, a blog)"],
                ['unverified', 'That he studied with over 900 scholars, began issuing fatwas at seventeen, compiled al-Muwatta over forty years, or was praised by al-Shafi\'i as the "proof of God" were not found, so they are not included.', null],
                ['unverified', "That Yahya's recension dominated North Africa and that Ibn al-Qasim carried al-Muwatta to Egypt were not found as stated and were removed.", null],
                ['unverified', 'His legal method (the practice of Medina, maslaha mursalah) was not checked.', null],
                ['unverified', 'Arabic spellings of names were taken from an earlier draft and were not checked. Quotes are not shown because their wording and sources were not checked.', null],
            ],
            'imam-al-shafii' => [
                ['found', 'Born in 150 AH (767 CE), most historians say in Gaza; died in Fustat, Egypt, in 204 AH (820 CE).', "IslamQA, 'A brief biography of Imam ash-Shafa`i' (answer 153652); Wikipedia, 'Al-Shafi'i'"],
                ['found', 'He belonged to the Quraysh, from the clan of Banu al-Muttalib.', "Wikipedia, 'Al-Shafi'i'; Encyclopaedia Britannica (1911 text via wehd.com)"],
                ['found', 'His father died in his infancy and his mother raised him in Mecca in poor circumstances.', "Wikipedia, 'Al-Shafi'i'; Encyclopaedia Britannica (1911 text via wehd.com)"],
                ['found', 'He spent time among the Hudhayl tribe and memorized their poetry and history.', 'IslamQA, answer 153652'],
                ['found', "He moved to Egypt in 199 AH and revised some of his works there; these were narrated by al-Rabi' al-Muradi (d. 270 AH).", 'Al Hakam, biography of Imam Shafi\'i (alhakam.org/?p=15123)'],
                ['found', 'While in Yemen he was accused of supporting an Alid revolt and was taken in chains to Harun al-Rashid, and his defence is reported to have led to his release.', "Wikipedia, 'Al-Shafi'i'; IslamQA, answer 153652"],
                ['found', "Malik is listed as his teacher, and Ahmad ibn Hanbal, al-Muzani and al-Rabi' al-Muradi are listed among his students.", "Wikishia, 'Muhammad b. Idris al-Shafi'i' (draft); Islamicfinder biography"],
                ['found', 'One scholar quoted by Wikipedia says his work began a new phase in the development of legal theory; al-Risala and al-Umm are among his notable works.', "Wikipedia, 'Al-Shafi'i'"],
                ['differs', 'Birthplace: Gaza according to most historians, Ashkelon according to others.', "IslamQA, answer 153652; Encyclopedia.com, 'Shafi'i, al-'"],
                ['differs', 'The Yemen arrest: Arab News gives 184 AH and Jazan, while Wikipedia gives 803 CE and Najran.', "Arab News (arabnews.com/news/578786); Wikipedia, 'Al-Shafi'i'"],
                ['differs', 'Al-Umm: tradition attributes it to him, but some scholars doubt he composed it himself, and the surviving books came through his students in Egypt.', "Encyclopedia.com, 'Shafi'i, al-'"],
                ['differs', 'His relationship with Ahmad ibn Hanbal: Patton and Wikipedia say Ahmad studied law with him, while Britannica says they apparently met only once.', "$p, p. 13; $britHanbal; $wikiHanbal"],
                ['differs', 'How he learned al-Muwatta: tradition says he had memorized it by age ten, while other accounts say he memorized it in nine days after borrowing a copy.', "Wikipedia, 'Al-Shafi'i'; Islamweb; Arab News (arabnews.com/news/578786)"],
                ['unverified', 'Why he revised his opinions in Egypt (new hadith narrators, deeper reflection) was not found; only contact with Maliki scholars there was reported.', null],
                ['unverified', 'That al-Risala was the first systematic work on legal theory, that it was written at the request of Abd al-Rahman ibn Mahdi, and the ranking of the four sources of law were not checked.', null],
                ['unverified', "Criticism he faced for revising his views, Mukhtasar al-Muzani as the school's main text, and al-Rabi's narration of al-Umm as the most relied upon were not found.", null],
                ['unverified', 'Arabic spellings of names were taken from an earlier draft and were not checked. Quotes are not shown because their wording and sources were not checked.', null],
            ],
            'imam-ahmad-ibn-hanbal' => [
                ['found', 'Born in Baghdad in 164 AH (780 CE) and died there in 241 AH (855 CE).', "$britHanbal; $wikiHanbal"],
                ['found', 'His parents came from Khorasan; his father died while he was an infant and his mother raised him.', "$p, pp. 10-11"],
                ['found', 'Began studying hadith at fifteen (179 AH).', "$p, p. 11; $britHanbal"],
                ['found', 'Travelled to Kufa, Basra, Mecca, Medina, Yemen, Syria and Mesopotamia to study hadith.', "$p, p. 12"],
                ['found', "Al-Shafi'i is reported to have said he left no one in Baghdad greater than Ahmad in fiqh, piety or learning.", "$p, p. 29, citing al-Subki and Ibn Khallikan"],
                ['found', 'Al-Bukhari, Muslim and his sons Salih and Abdullah are listed among those who heard hadith from him.', "$p, p. 26"],
                ['found', 'The Musnad is reported to contain about 30,000 hadith (some accounts say 40,000), chosen from 700,000 to 750,000.', "$p, p. 19"],
                ['found', 'The Musnad survives in the form edited by his son Abdullah, who added narrations of his own.', "$p, pp. 20-21"],
                ['found', 'The Mihna is dated 218-234 AH.', "$p, p. 1"],
                ['found', "Caliph al-Mu'tasim had him flogged in the palace courtyard after other efforts to persuade him failed.", "$p, p. 3"],
                ['found', 'Caliph al-Mutawakkil revoked the decree that the Quran was created.', "$p, p. 54"],
                ['found', 'He treated the Traditions as a sound basis for argument in law and religion, and the Hanbali school is described as the most traditional of the four.', $britHanbal],
                ['differs', "Whether he studied law with al-Shafi'i: Patton and Wikipedia say he did, while Britannica says they apparently met only once.", "$p, p. 13; $britHanbal; $wikiHanbal"],
                ['differs', 'Place of birth: Baghdad is the most accepted view, while some historians say Merv.', $wikiHanbal],
                ['differs', 'When the Mihna ended: Patton dates it to 234 AH, while another researcher says the policy probably ended between 234 and 237 AH.', "$p, p. 1; $hurvitz"],
                ['differs', 'Whether he held firm: Sunni accounts say he never gave way, while some non-Sunni authors claimed he did.', $hurvitz],
                ['differs', 'Length of imprisonment and number of lashes: a popular Q&A site mentions 28 months and 34 lashes, while an academic study notes that later sources embellished the story of the trial.', "IslamQA.org (Hanafi section); Cooperson, 'Two Abbasid Trials: Ahmad ibn Hanbal and Hunayn b. Ishaq'"],
                ['differs', "Imprisonment under al-Ma'mun: Wikipedia says throughout his reign, while Britannica says the caliph died while Ahmad was being sent to him and the trial took place before al-Mu'tasim.", "$wikiHanbal; $britHanbal"],
                ['differs', 'Who wrote al-Sunna: IslamWeb attributes it to his son Abdullah, while Wikipedia attributes it to his son Salih; neither presents it as his own work.', "IslamWeb fatwa on As-Sunnah by Abdullah ibn Ahmad; $wikiHanbal"],
                ['unverified', 'The claim that he memorized over one million hadith has no figure in the sources we read: Wikipedia says only that he is widely recognized as memorizing the most hadith, and Patton gives 700,000 to 750,000 as the pool for the Musnad.', null],
                ['unverified', 'Attribution of Kitab al-Zuhd, and the claim that the Musnad is the largest collection by a single scholar, were not checked; the list of works in the digitised Patton text could not be read.', null],
                ['unverified', 'Whether Salih wrote a biography of his father, and the claim that he preferred even a weak hadith over analogy, were not checked.', null],
                ['unverified', 'Arabic spellings of names were taken from an earlier draft and were not checked. Quotes are not shown because their wording and sources were not checked.', null],
            ],
        ];
    }
}
