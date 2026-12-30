<?php
namespace Tests;

use App\Rates;
use PHPUnit\Framework\TestCase;

class RatesTest extends TestCase
{
    public function test_convert_multiplies_the_amount_by_the_rate(): void
    {
        $raw = ['date' => '2026-12-30', 'rates' => ['USD' => 1.5]];

        $this->assertSame(
            ['date' => '2026-12-30', 'rate' => 1.5, 'result' => 999.0],
            Rates::convert($raw, 'USD', 100)
        );
    }

    public function test_convert_rejects_an_answer_without_the_rate(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Rates::convert(['rates' => []], 'USD', 100);
    }

    public function test_is_valid_rejects_bad_input(): void
    {
        $this->assertFalse(Rates::isValid('EUR', 'EUR', '10'));
        $this->assertFalse(Rates::isValid('EUR', 'XXX', '10'));
        $this->assertFalse(Rates::isValid('EUR', 'USD', '-5'));
    }
}
