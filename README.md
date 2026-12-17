# wispr/format

Formatting helpers: money, dates, numbers, strings. Pure, locale-aware, no
dependency.

```php
Money::format(4500, 'EUR', 'fr');   // 45,00 €
Money::format(4500, 'USD', 'en');   // $45.00
Money::parse('45,00 €');            // 4500
Date::human('2026-12-25', 'fr');    // 25 décembre 2026
Date::relative('2026-12-25', '2026-12-11', 'en');  // in 14 days
Number::plural(0, 'gift');          // 0 gifts
Str::slug('Crêpes au sucre');       // crepes-au-sucre
```

## Two rules decide what belongs here

**Purity.** Same inputs, same outputs. No disk, no network, no database, no hidden
clock: `Date::relative()` takes the reference date as an argument, which is why it
can be tested and why it answers the same thing tomorrow.

**Domain.** The package formats. If a function fetches a rate, converts a
currency, or generates a random string, it belongs somewhere else — and the name
of the package is what refuses it.

The third test is the one that catches a function borrowed from an application:
**its unit test must contain no word from that application's domain.** If the test
needs a "pledge" or a "wishlist" to exist, the function is not generic.

## Money is integers

Amounts are cents, always. `0.1 + 0.2` is the reason invoices are off by a cent, so
no amount ever passes through a float. The currency is **explicit** and never
inferred from the locale: a French reader can look at dollars.

```php
Money::format(4500, 'USD', 'fr');   // 45,00 $  — the language changed, not the currency
```

## Locale data

`intl` gives all of CLDR when it is installed. Without it, a table covers `en` and
`fr` — detection, never requirement, the same rule as Imagick in `wispr/images`.
French uses a narrow no-break space (U+202F) before the symbol: with an ordinary
space, `45,00 €` wraps and the symbol lands alone on the next line.

## Tests

```sh
php8.6 tests/format.php   # 32 checks, no database, no server
```
