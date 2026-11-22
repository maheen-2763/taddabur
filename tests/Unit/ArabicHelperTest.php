<?php

namespace Tests\Unit;

use App\Helpers\ArabicHelper;
use PHPUnit\Framework\TestCase;

class ArabicHelperTest extends TestCase
{
    public function test_wraps_honorific_in_span(): void
    {
        $this->assertSame(
            'Prophet <span class="arabic-symbol">ﷺ</span>',
            ArabicHelper::wrapHonorificsInHtml('Prophet ﷺ')
        );
    }

    public function test_wraps_every_occurrence(): void
    {
        $out = ArabicHelper::wrapHonorificsInHtml('ﷺ and ﷺ');

        $this->assertSame(2, substr_count($out, '<span class="arabic-symbol">'));
    }

    public function test_null_and_empty_return_empty_string(): void
    {
        $this->assertSame('', ArabicHelper::wrapHonorificsInHtml(null));
        $this->assertSame('', ArabicHelper::wrapHonorificsInHtml(''));
    }

    public function test_zero_string_is_preserved(): void
    {
        $this->assertSame('0', ArabicHelper::wrapHonorificsInHtml('0'));
    }

    public function test_text_without_honorific_is_unchanged(): void
    {
        $this->assertSame('Plain text', ArabicHelper::wrapHonorificsInHtml('Plain text'));
    }
}
