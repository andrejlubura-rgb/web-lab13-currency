<?php
namespace App;

/** Pure functions: no network, no database, easy to test. */
class Rates
{
    public const CURRENCIES = ['EUR', 'USD', 'GBP', 'CHF', 'JPY'];

    public static function isValid(string $from, string $to, mixed $amount): bool
    {
        return in_array($from, self::CURRENCIES, true)
            && in_array($to, self::CURRENCIES, true)
            && $from !== $to
            && is_numeric($amount)
            && $amount > 0;
    }

    /** The raw API answer -> only what the page needs. */
    public static function convert(array $raw, string $to, float $amount): array
    {
        if (!isset($raw['rates'][$to])) {
            throw new \InvalidArgumentException('The API answer has no rate for ' . $to . '.');
        }
        $rate = (float) $raw['rates'][$to];
        return [
            'date'   => $raw['date'] ?? null,
            'rate'   => $rate,
            'result' => round($amount * $rate, 2),
        ];
    }
}
