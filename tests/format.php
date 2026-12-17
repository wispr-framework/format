<?php

declare(strict_types=1);

require __DIR__ . '/../src/Locale.php';
require __DIR__ . '/../src/Money.php';
require __DIR__ . '/../src/Date.php';
require __DIR__ . '/../src/Number.php';
require __DIR__ . '/../src/Str.php';

use Wispr\Format\Date;
use Wispr\Format\Money;
use Wispr\Format\Number;
use Wispr\Format\Str;

$passed = 0;
$failed = 0;

function check(string $label, $actual, $expected): void
{
    global $passed, $failed;

    if ($actual === $expected) {
        $passed++;
        printf("  ok   %s\n", $label);

        return;
    }

    $failed++;
    printf("  FAIL %s — attendu %s, obtenu %s\n", $label, var_export($expected, true), var_export($actual, true));
}

echo "\nwispr/format\n\n";

// Everything below is invented: no concept of any application appears.
check('euros, French', Money::format(4500, 'EUR', 'fr'), "45,00\u{202F}€");
check('euros, English', Money::format(4500, 'EUR', 'en'), '€45.00');
check('dollars stay dollars in French', Money::format(4500, 'USD', 'fr'), "45,00\u{202F}$");
check('thousands are grouped', Money::format(123456789, 'EUR', 'fr'), "1\u{202F}234\u{202F}567,89\u{202F}€");
check('zero is zero', Money::format(0, 'EUR', 'fr'), "0,00\u{202F}€");
check('negative', Money::format(-150, 'EUR', 'en'), '-€1.50');
check('one cent stays two digits', Money::format(5, 'EUR', 'en'), '€0.05');

check('parse French', Money::parse('45,00 €'), 4500);
check('parse English', Money::parse('$45.00'), 4500);
check('parse with thousands', Money::parse('1 234,56'), 123456);
check('parse an integer', Money::parse('45'), 4500);
check('parse rubbish', Money::parse('abc'), 0);
check('parse negative', Money::parse('-12,50'), -1250);

check('date in French', Date::human('2026-12-25', 'fr'), '25 décembre 2026');
check('date in English', Date::human('2026-12-25', 'en'), '25 December 2026');
check('a bad date is returned as is', Date::human('nope', 'fr'), 'nope');

check('tomorrow', Date::relative('2026-12-25', '2026-12-24', 'en'), 'tomorrow');
check('today', Date::relative('2026-12-25', '2026-12-25', 'fr'), "aujourd'hui");
check('two weeks ahead', Date::relative('2026-12-25', '2026-12-11', 'en'), 'in 14 days');
check('yesterday', Date::relative('2026-12-24', '2026-12-25', 'en'), 'yesterday');
check('past, in French', Date::relative('2026-12-01', '2026-12-11', 'fr'), 'il y a 10 jours');

check('plural, English', Number::plural(3, 'gift'), '3 gifts');
check('singular, English', Number::plural(1, 'gift'), '1 gift');
check('zero is plural in English', Number::plural(0, 'gift'), '0 gifts');
check('zero is singular in French', Number::plural(0, 'cadeau', 'cadeaux', 'fr'), '0 cadeau');
check('plural, French', Number::plural(2, 'cadeau', 'cadeaux', 'fr'), '2 cadeaux');

check('percent, French', Number::percent(0.42, 0, 'fr'), '42 %');
check('percent, English', Number::percent(0.42, 0, 'en'), '42%');

check('slug', Str::slug('Crêpes au sucre'), 'crepes-au-sucre');
check('slug with punctuation', Str::slug('  Coffee & cake!  '), 'coffee-cake');
check('truncate on a word', Str::truncate('The quick brown fox jumps', 15), 'The quick…');
check('truncate keeps a short string', Str::truncate('short', 20), 'short');

printf("\n%d passed, %d failed\n", $passed, $failed);
exit($failed === 0 ? 0 : 1);
