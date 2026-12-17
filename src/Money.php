<?php

declare(strict_types=1);

namespace Wispr\Format;

/**
 * Money, from integer cents to text and back.
 *
 * Amounts never pass through a float: 0.1 + 0.2 is the reason invoices are off by
 * a cent. The currency is always explicit — a French reader can look at dollars.
 */
final class Money
{
    private const SYMBOLS = ['EUR' => '€', 'USD' => '$', 'GBP' => '£', 'CHF' => 'CHF'];

    public static function format(int $cents, string $currency = 'EUR', ?string $locale = null): string
    {
        $data = Locale::data((string) $locale);
        $negative = $cents < 0;
        $absolute = abs($cents);

        $whole = intdiv($absolute, 100);
        $fraction = $absolute % 100;

        $grouped = number_format($whole, 0, $data['decimal'], (string) $data['group']);
        $number = $grouped . $data['decimal'] . str_pad((string) $fraction, 2, '0', STR_PAD_LEFT);
        $symbol = self::SYMBOLS[strtoupper($currency)] ?? strtoupper($currency);

        $text = $data['currencyFirst']
            ? $symbol . $number
            : $number . $data['space'] . $symbol;

        return $negative ? '-' . $text : $text;
    }

    /**
     * "45,00" and "45.00" both read as 4500. The last separator wins, so a
     * thousands comma is never mistaken for a decimal one.
     */
    public static function parse(string $input): int
    {
        $clean = preg_replace('/[^\d,.\-]/u', '', $input) ?? '';

        if ($clean === '' || $clean === '-') {
            return 0;
        }

        $negative = str_starts_with($clean, '-');
        $clean = ltrim($clean, '-');

        $lastComma = strrpos($clean, ',');
        $lastDot = strrpos($clean, '.');

        if ($lastComma !== false && $lastDot !== false) {
            $decimalAt = max($lastComma, $lastDot);
            $whole = substr($clean, 0, $decimalAt);
            $fraction = substr($clean, $decimalAt + 1);
        } elseif ($lastComma !== false) {
            $whole = substr($clean, 0, $lastComma);
            $fraction = substr($clean, $lastComma + 1);
        } elseif ($lastDot !== false) {
            $whole = substr($clean, 0, $lastDot);
            $fraction = substr($clean, $lastDot + 1);
        } else {
            $whole = $clean;
            $fraction = '';
        }

        $whole = preg_replace('/\D/', '', $whole) ?? '0';
        $fraction = substr(preg_replace('/\D/', '', $fraction) ?? '', 0, 2);
        $fraction = str_pad($fraction, 2, '0', STR_PAD_RIGHT);

        $cents = (int) $whole * 100 + (int) $fraction;

        return $negative ? -$cents : $cents;
    }
}
