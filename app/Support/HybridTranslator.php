<?php

namespace App\Support;

use Illuminate\Translation\Translator;

/**
 * The translator of a hybrid class (App\Support\Hybrid): each text in the
 * language to learn is laid next to its English. Only texts asked for in the
 * page's language are mixed - a text asked for in a given language (e.g.
 * trans('surveys.diets', [], 'en')) comes as it is.
 *
 * A text with a short version - the same key ending in "_hy" - is shown short
 * (Daniel, 2026-11-02: "en híbrido, haz todo más corto y sencillo"); short
 * enough, it comes in both languages instead of English only.
 *
 * A value that each language writes its own way - an amount, a date, a name - may be
 * given as a function of the language: __('invest.worth', ['amount' => Money::said(20)])
 * puts "20,00 Ƶ" in the German and "Ƶ 20.00" in the English next to it.
 */
class HybridTranslator extends Translator
{
    public function get($key, array $replace = [], $locale = null, $fallback = true)
    {
        if ($locale !== null || !Hybrid::on() || !is_string($key) || Hybrid::skips($key)) {
            return parent::get($key, $this->said($replace, $locale), $locale, $fallback);
        }

        $key = $this->shortKey($key);

        $english = Hybrid::slots(parent::get($key, $this->said($replace, 'en'), 'en', $fallback));

        return Hybrid::mixAny(parent::get($key, $this->said($replace), $locale, $fallback), $english);
    }

    public function choice($key, $number, array $replace = [], $locale = null)
    {
        if ($locale !== null || !Hybrid::on()) {
            return parent::choice($key, $number, $this->said($replace, $locale), $locale);
        }

        $key = $this->shortKey($key);
        // each language picks its own plural form first, then they are mixed
        $target = Hybrid::without(fn () => parent::choice($key, $number, $this->said($replace)));
        $english = Hybrid::without(fn () => parent::choice($key, $number, $this->said($replace, 'en'), 'en'));

        return Hybrid::mix($target, $english);
    }

    /**
     * The values as this language writes them: the ones given as a function of the language are asked for it, and in an English
     * sentence of a page in another language "20 %" is "20%", "1.000 Ƶ" is "Ƶ 1,000" and "noviembre" is "November".
     */
    private function said(array $values, ?string $locale = null): array
    {
        $english = $locale === 'en' && $this->getLocale() !== 'en';

        return array_map(function ($value) use ($locale, $english) {
            if ($value instanceof \Closure) {
                return $value($locale ?? $this->getLocale());
            }

            return $english && is_string($value) ? Hybrid::english($value) : $value;
        }, $values);
    }

    /** The text's short version ("<key>_hy") when it has one. */
    private function shortKey(string $key): string
    {
        $short = $key . '_hy';

        return parent::get($short, [], null, true) !== $short ? $short : $key;
    }
}
