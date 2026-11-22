<?php

namespace App\Helpers;

use Alkoumi\LaravelHijriDate\Hijri;

class ArabicHelper
{
    /**
     * Convert Western Arabic numerals to Eastern Arabic numerals
     * 1234567890 → ١٢٣٤٥٦٧٨٩٠
     */
    public static function toEasternArabic(int $number): string
    {
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

        return str_replace($western, $eastern, (string) $number);
    }

    public static function normalizeArabic(string $text): string
    {
        // Step 1: Diacritics (zabar, zer, pesh, sukun, tanween, shadda) hatao
        $text = preg_replace('/[\x{0610}-\x{061A}\x{064B}-\x{065F}\x{06D6}-\x{06ED}]/u', '', $text);

        // Step 2: Alef variants ko normal Alef mein convert karo
        // أ (hamza-above) إ (hamza-below) آ (madda) ٱ (wasla) → ا
        $text = preg_replace('/[\x{0622}\x{0623}\x{0625}\x{0671}]/u', 'ا', $text);

        // Step 3: Ta Marbuta → Ha (ة → ه) — optional, search ke liye helpful
        $text = str_replace('ة', 'ه', $text);

        // Step 4: Alef Maksura → Ya (ى → ي)
        $text = str_replace('ى', 'ي', $text);

        // Step 5: Extra whitespace clean karo
        return trim(preg_replace('/\s+/', ' ', $text));
    }

    /**
     * Hijri Date
     */
    public static function hijriDate(): string
    {
        return Hijri::Date('j F Y').' هـ';
    }

    public static function stripBismillah(string $text): string
    {
        $patterns = [
            'بِسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ',
            'بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ',
        ];

        foreach ($patterns as $pattern) {

            if (str_starts_with($text, $pattern)) {
                return trim(
                    mb_substr($text, mb_strlen($pattern))
                );
            }
        }

        return $text;
    }

    public static function wrapHonorifics(?string $text): string
    {
        if (! $text) {
            return '';
        }

        // Pehle escape (XSS se bachav), phir ﷺ ko span mein wrap karo
        return str_replace('ﷺ', '<span class="arabic-symbol">ﷺ</span>', e($text));
    }

    /**
     * Wraps the honorific symbol in a span.
     * Expects input that is ALREADY HTML-escaped (use via the @honor directive).
     */
    public static function wrapHonorificsInHtml(?string $escapedHtml): string
    {
        if ($escapedHtml === null || $escapedHtml === '') {
            return '';
        }

        return str_replace('ﷺ', '<span class="arabic-symbol">ﷺ</span>', $escapedHtml);
    }

    public static function normalizeForCompare(string $text): string
    {
        // tatweel aur saari harakat/combining marks hatao
        $text = preg_replace('/[\x{0640}\p{Mn}]/u', '', $text);

        // alef ke rup ek karo, ya maksura ko ya karo (ta marbuta ko mat chhedo)
        $text = preg_replace('/[\x{0622}\x{0623}\x{0625}\x{0671}]/u', 'ا', $text);
        $text = str_replace('ى', 'ي', $text);

        // punctuation hatao, sirf harf aur space rakho
        $text = preg_replace('/[^\p{L}\s]/u', ' ', $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    public static function normalizeHarakat(string $text): string
    {
        // chhupe nishaan, tatweel aur sukun hatao
        $text = preg_replace('/[\x{200B}-\x{200F}\x{FEFF}\x{0640}\x{0652}]/u', '', $text);

        // alef ke rup ek karo, ى ko ي karo
        $text = str_replace(['أ', 'إ', 'آ', 'ٱ'], 'ا', $text);
        $text = str_replace('ى', 'ي', $text);

        // harakat ki tarteeb dono taraf ek jaisi karo
        if (class_exists(\Normalizer::class)) {
            $text = \Normalizer::normalize($text, \Normalizer::FORM_D);
        }

        // sirf harf, harakat aur space rakho
        $text = preg_replace('/[^\p{L}\p{Mn}\s]/u', ' ', $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
