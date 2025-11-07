<?php

namespace Tests\Unit;

use Core\Helper;
use PHPUnit\Framework\TestCase;

class HelperTest extends TestCase
{
    public function testSlugConvertsTurkishCharacters(): void
    {
        $slug = Helper::slug('Çılgın Köpek Maması 2.0!');
        $this->assertSame('cilgin-kopek-mamasi-2-0', $slug);
    }

    public function testFormatPriceUsesTurkishFormatting(): void
    {
        $formatted = Helper::formatPrice(1234.5);
        $this->assertSame('1.234,50 ₺', $formatted);
    }
}

