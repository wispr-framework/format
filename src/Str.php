<?php

declare(strict_types=1);

namespace Wispr\Format;

final class Str
{
    /** Without `intl`, the accents are folded by hand: a slug must never carry them. */
    public static function slug(string $text): string
    {
        $map = [
            'à'=>'a','á'=>'a','â'=>'a','ä'=>'a','ã'=>'a','å'=>'a','ç'=>'c','è'=>'e','é'=>'e','ê'=>'e','ë'=>'e',
            'ì'=>'i','í'=>'i','î'=>'i','ï'=>'i','ñ'=>'n','ò'=>'o','ó'=>'o','ô'=>'o','ö'=>'o','õ'=>'o','ø'=>'o',
            'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u','ý'=>'y','ÿ'=>'y','ß'=>'ss','æ'=>'ae','œ'=>'oe',
            'À'=>'a','Á'=>'a','Â'=>'a','Ä'=>'a','Ç'=>'c','È'=>'e','É'=>'e','Ê'=>'e','Ë'=>'e','Î'=>'i','Ï'=>'i',
            'Ô'=>'o','Ö'=>'o','Ù'=>'u','Û'=>'u','Ü'=>'u','Œ'=>'oe','Ÿ'=>'y',
        ];

        $ascii = strtr($text, $map);
        $ascii = strtolower(trim($ascii));
        $ascii = preg_replace('/[^a-z0-9]+/', '-', $ascii) ?? '';

        return trim($ascii, '-');
    }

    /** Cuts on a word boundary when one is close enough, and marks the cut. */
    public static function truncate(string $text, int $length, string $end = '…'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        $cut = mb_substr($text, 0, $length);
        $space = mb_strrpos($cut, ' ');

        if ($space !== false && $space > $length / 2) {
            $cut = mb_substr($cut, 0, $space);
        }

        return rtrim($cut, " ,.;:") . $end;
    }
}
