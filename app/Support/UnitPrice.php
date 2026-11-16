<?php

namespace App\Support;

/**
 * The unit price on the Supermarket's shelf labels and receipts (Daniel,
 * 2026-11-15: "precio por kilo en las etiquetas del Supermarket", for PISA's
 * unit prices): the price per kilo, litre or unit next to the price of what
 * you buy, as every shop in the EU must show it (Directive 98/6/EC; es
 * "precio por unidad de medida", fr "prix à l'unité de mesure", de
 * "Grundpreis"). A product's unit and pack come from supermarkets.unit and
 * pack_size (migration 2026_11_15_210000, Admin > Supermarket).
 */
class UnitPrice
{
    public const UNITS = ['kg', 'l', 'unit'];

    /**
     * A product's label, or null without a unit:
     *  - sold loose (no pack), the price is per kilo or per unit: "7,72 Ƶ/kg",
     *    "Price per kilo", and the cart counts kilos;
     *  - a pack: its price, then what it holds and its unit price: "3,00 Ƶ",
     *    "250 g · 12,00 Ƶ/kg".
     *
     * @return array{price: string, note: string, qty: ?string}|null
     */
    public static function label(?string $unit, $packSize, float $price): ?array
    {
        if (!in_array($unit, self::UNITS, true)) {
            return null;
        }
        $pack = (float) $packSize;
        if ($pack <= 0) {
            return [
                'price' => zeds($price) . self::per($unit),
                'note' => __('shop.unit.loose.' . $unit),
                'qty' => $unit === 'unit' ? null : __('shop.unit.short.' . $unit),
            ];
        }

        return [
            'price' => zeds($price),
            'note' => self::pack($unit, $pack) . ' · ' . zeds($price / $pack) . self::per($unit),
            'qty' => null,
        ];
    }

    /** "/kg", "/L", "/unit", in the student's language (L, not l: on a receipt "1 l" reads "11"). */
    public static function per(string $unit): string
    {
        return __('shop.unit.per.' . $unit);
    }

    /** What a pack holds: "250 g", "1 kg", "1,5 kg", "500 ml", "1 L", "6 units". */
    public static function pack(string $unit, float $size): string
    {
        if ($unit === 'unit') {
            $count = (int) round($size);

            return trans_choice('shop.unit.units', $count, ['n' => $count]);
        }
        if ($size < 1) {
            return Money::number($size * 1000, 0) . ' ' . ($unit === 'kg' ? 'g' : 'ml');
        }

        return Money::number($size, floor($size) == $size ? 0 : 1) . ' ' . __('shop.unit.short.' . $unit);
    }
}
