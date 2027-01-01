<?php

namespace App\Support;

/**
 * An amount of zeds written one way across the bank, the way the student's
 * language writes money (bank review, 2026-10-29: the bank showed "Ƶ 2,269.91",
 * "2,269.91 ZEDS" and "Ƶ 0" side by side): en "Ƶ 1,234.56", es/de
 * "1.234,56 Ƶ", fr "1 234,56 Ƶ". A whole amount has no cents, "1.200 Ƶ"
 * (Daniel, 2026-12-29: «evita los decimales en todo»).
 */
class Money
{
    private const STYLES = [
        // decimal mark, thousands mark, symbol before the number
        'en' => ['.', ',', true],
        'es' => [',', '.', false],
        'de' => [',', '.', false],
        'fr' => [',', "\u{202F}", false],
    ];

    /** The same rules for a page's script: {dec, thou, before}. */
    public static function style(?string $locale = null): array
    {
        [$decimal, $thousands, $before] = self::STYLES[$locale ?? app()->getLocale()] ?? self::STYLES['en'];

        return ['dec' => $decimal, 'thou' => $thousands, 'before' => $before];
    }

    /** Just the number, written the same way - for texts that say "ZEDS" themselves. */
    public static function number(float|int|string|null $amount, int $decimals = 2, ?string $locale = null): string
    {
        [$decimal, $thousands] = self::STYLES[$locale ?? app()->getLocale()] ?? self::STYLES['en'];

        return number_format(round((float) $amount, $decimals), $decimals, $decimal, $thousands);
    }

    /** The same without the symbol, for texts that write it themselves ("Ƶ :min"): "65", "67.23". */
    public static function bare(float|int|string|null $amount, ?string $locale = null): string
    {
        $value = round((float) $amount, 2);

        return self::number($value, $value === round($value) ? 0 : 2, $locale);
    }

    public static function format(float|int|string|null $amount, bool $sign = false, ?string $locale = null): string
    {
        [$decimal, $thousands, $before] = self::STYLES[$locale ?? app()->getLocale()] ?? self::STYLES['en'];
        $value = round((float) $amount, 2);
        $number = number_format(abs($value), $value === round($value) ? 0 : 2, $decimal, $thousands);
        $prefix = $value < 0 ? '−' : ($sign && $value > 0 ? '+' : '');

        return $before ? $prefix . 'Ƶ ' . $number : $prefix . $number . "\u{00A0}Ƶ";
    }

    /**
     * The same inside a text of a class that reads two languages (App\Support\HybridTranslator): each of them writes it its own
     * way, and never in two lines. __('invest.today', ['value' => Money::said(20)])
     */
    public static function said(float|int|string|null $amount, bool $sign = false): \Closure
    {
        return fn (string $locale) => str_replace(' ', "\u{00A0}", self::format($amount, $sign, $locale));
    }

    /** Without cents when it has none, and with the symbol where the language puts it: "Ƶ 4", "$4.70", "4,70 €". */
    public static function short(float $amount, string $symbol = 'Ƶ', ?string $locale = null): string
    {
        $number = self::number(abs($amount), abs($amount - round($amount)) < .004 ? 0 : 2, $locale);
        $before = (self::STYLES[$locale ?? app()->getLocale()] ?? self::STYLES['en'])[2];

        return ($amount < 0 ? '−' : '') . ($before ? $symbol . ($symbol === 'Ƶ' ? "\u{00A0}" : '') . $number : $number . "\u{00A0}" . $symbol);
    }

    /** A number with the decimals it has, up to $most, and a real minus. */
    public static function plain(float $number, int $most = 2, ?string $locale = null): string
    {
        $decimals = strlen(rtrim(substr(strrchr(number_format($number, $most, '.', ''), '.'), 1), '0'));

        return ($number < 0 ? '−' : '') . self::number(abs($number), $decimals, $locale);
    }

    /** A rate (0.02) as the student's language (or $locale) writes it: en "2%", es/fr/de "2 %". */
    public static function percent(float $rate, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $number = rtrim(rtrim(self::number($rate * 100, 1, $locale), '0'), '.,');

        return $locale === 'en' ? $number . '%' : $number . "\u{00A0}%";
    }

    /**
     * An amount, a percentage or a number written the way the page's language does, as English writes it: "1.000,50 Ƶ" ->
     * "Ƶ 1,000.50", "20 %" -> "20%", "1.203" -> "1,203". Anything else comes back as it is. For the English next to the
     * language to learn (App\Support\HybridTranslator).
     */
    public static function inEnglish(string $value, ?string $locale = null): string
    {
        if (str_contains($value, ' = ')) { // "1 Ƶ = 0,87 GBP"
            [$one, $other] = explode(' = ', $value, 2);

            return $one . ' = ' . self::inEnglish($other, $locale);
        }

        [$decimal, $thousands] = self::STYLES[$locale ?? app()->getLocale()] ?? self::STYLES['en'];
        $group = $thousands === '.' ? '\.' : '[\x{202F}\x{00A0} ]';
        if ($decimal === '.' || !preg_match('/^([−+-]?)(\d{1,3}(?:' . $group . '\d{3})+|\d+)(?:,(\d+))?(?:[\x{202F}\x{00A0} ]?(Ƶ|%|€|\$|£|zeds?|(?-i:[A-Z]{3})))?$/iu', $value, $part)) {
            return $value;
        }

        [, $sign, $whole] = $part;
        $cents = $part[3] ?? '';
        $grouped = (bool) preg_match('/\D/u', $whole);
        if (strlen($cents) === 3 && !$grouped && $whole !== '0') {
            return $value; // "1,000": it is English already
        }

        $number = ($grouped ? number_format((int) preg_replace('/\D/u', '', $whole)) : $whole) . ($cents === '' ? '' : '.' . $cents);

        return $sign . match ($unit = $part[4] ?? '') {
            '' => $number,
            '%' => $number . '%',
            'Ƶ' => "Ƶ\u{00A0}" . $number,
            '€', '$', '£' => $unit . $number,
            default => $number . "\u{00A0}" . (ctype_upper($unit) ? $unit : mb_strtolower($unit)),
        };
    }
}
