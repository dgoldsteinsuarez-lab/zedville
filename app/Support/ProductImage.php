<?php

namespace App\Support;

/**
 * The picture shown for a shop or supermarket product. No product has an
 * uploaded image yet, and the shop pages showed a broken picture for every
 * item (Daniel's screenshot, 2026-10-25) - so a product without one gets a
 * small icon for its category instead.
 */
class ProductImage
{
    private const ICONS = [
        'Clothing' => '👕', 'Luxury' => '👔', 'Accessories' => '👜', 'Sports' => '⚽',
        'Music Instruments' => '🎸', 'Electronics' => '💻', 'Stationery' => '✏️',
        'Personal Care & Household' => '🧴', 'Home & Comfort' => '🛋️',
    ];

    /**
     * The products without a photo, drawn by code (tools/pictures, "s_<name>"): images/shop. Some had the photo of another
     * thing: the footballs, an American football; the basses, electric guitars; the flutes, a recorder and an oboe.
     */
    private const DRAWN = ['Cushion' => 'cushion', 'Throw Blanket' => 'blanket', 'Curtains' => 'curtains', 'Rug' => 'rug', 'Bean Bag' => 'beanbag',
        'Practice Football' => 'football', 'Official Football' => 'matchball',
        'Bass Guitar' => 'bass', 'Bass Guitar Pro' => 'basspro', 'Flute Beginner' => 'flute', 'Flute Concert' => 'concertflute'];

    /** The drawing of a product without a photo, if there is one. */
    public static function drawn(object $product): ?string
    {
        $name = self::DRAWN[$product->product_name ?? ''] ?? null;

        return $name ? $name . '.webp' : null;
    }

    /** $folder: 'products' (the mall shops) or 'supermarket'. */
    public static function url(object $product, string $folder = 'products'): string
    {
        if (!empty($product->image)) {
            return url("public/uploads/{$folder}/" . $product->image);
        }

        if ($drawn = self::drawn($product)) {
            return asset('images/shop/' . $drawn);
        }

        $icon = self::ICONS[$product->category ?? ''] ?? '🛒';
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="#E9F6F1"/>'
            . '<text x="32" y="43" font-size="30" text-anchor="middle">' . $icon . '</text></svg>';

        return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
    }
}
