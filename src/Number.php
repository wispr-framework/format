<?php

declare(strict_types=1);

namespace Wispr\Format;

final class Number
{
    /**
     * English pluralises from two, French from two as well — but French keeps
     * the singular at zero, and that is the detail a naive helper gets wrong.
     */
    public static function plural(int $count, string $singular, ?string $plural = null, ?string $locale = null): string
    {
        $tag = Locale::resolve($locale);

        // English pluralises everything but one, zero included; French keeps the
        // singular below two. Two rules, not one threshold.
        $plural ??= $tag === 'en' ? $singular . 's' : $singular;
        $isSingular = $tag === 'en' ? $count === 1 : $count < 2;

        return $count . ' ' . ($isSingular ? $singular : $plural);
    }

    /** 0.42 → "42 %" (fr) or "42%" (en). */
    public static function percent(float $ratio, int $decimals = 0, ?string $locale = null): string
    {
        $data = Locale::data((string) $locale);
        $value = number_format($ratio * 100, $decimals, $data['decimal'], '');

        return str_replace('{n}', $value, (string) $data['percent']);
    }
}
