<?php

declare(strict_types=1);

namespace Wispr\Format;

/**
 * Dates: ISO in, readable out.
 *
 * Every method takes the reference date it needs — no hidden clock. A formatter
 * that reads `time()` cannot be tested and answers differently tomorrow.
 */
final class Date
{
    public static function human(string $iso, ?string $locale = null): string
    {
        $date = self::parse($iso);

        if ($date === null) {
            return $iso;
        }

        $data = Locale::data((string) $locale);

        return $date->format('j') . ' ' . $data['months'][(int) $date->format('n') - 1] . ' ' . $date->format('Y');
    }

    /** Days from the reference date, phrased the way each language does it. */
    public static function relative(string $iso, string $fromIso, ?string $locale = null): string
    {
        $target = self::parse($iso);
        $from = self::parse($fromIso);

        if ($target === null || $from === null) {
            return $iso;
        }

        $days = (int) $from->diff($target)->format('%r%a');
        $data = Locale::data((string) $locale);

        if ($days === 0) {
            return (string) $data['today'];
        }

        if ($days === 1) {
            return (string) $data['tomorrow'];
        }

        if ($days === -1) {
            return (string) $data['yesterday'];
        }

        $phrase = str_replace('{n}', (string) abs($days), (string) $data['days']);

        return str_replace('{n}', $phrase, (string) ($days > 0 ? $data['in'] : $data['ago']));
    }

    private static function parse(string $iso): ?\DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $iso, new \DateTimeZone('UTC'));

        return $date === false ? null : $date;
    }
}
