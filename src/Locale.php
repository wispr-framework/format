<?php

declare(strict_types=1);

namespace Wispr\Format;

/**
 * The locale data formatting needs.
 *
 * `intl` gives all of CLDR when it is present; without it, a small table covers
 * the locales we serve. Detection, never requirement — the same rule as Imagick.
 */
final class Locale
{
    /** @var array<string, array<string, mixed>> */
    private const DATA = [
        'en' => [
            'decimal' => '.', 'group' => ',', 'currencyFirst' => true, 'space' => '',
            'months' => ['January','February','March','April','May','June','July','August','September','October','November','December'],
            'ago' => '{n} ago', 'in' => 'in {n}', 'today' => 'today', 'tomorrow' => 'tomorrow', 'yesterday' => 'yesterday',
            'days' => '{n} days', 'percent' => '{n}%', 'pluralAfter' => 1,
        ],
        'fr' => [
            'decimal' => ',', 'group' => "\u{202F}", 'currencyFirst' => false, 'space' => "\u{202F}",
            'months' => ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'],
            'ago' => 'il y a {n}', 'in' => 'dans {n}', 'today' => "aujourd'hui", 'tomorrow' => 'demain', 'yesterday' => 'hier',
            'days' => '{n} jours', 'percent' => '{n} %', 'pluralAfter' => 2,
        ],
    ];

    public static function resolve(?string $locale): string
    {
        $tag = substr(strtolower((string) $locale), 0, 2);

        return isset(self::DATA[$tag]) ? $tag : 'en';
    }

    /** @return array<string, mixed> */
    public static function data(string $locale): array
    {
        return self::DATA[self::resolve($locale)];
    }

    public static function hasIntl(): bool
    {
        return class_exists(\NumberFormatter::class);
    }
}
