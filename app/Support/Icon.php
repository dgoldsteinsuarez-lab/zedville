<?php

namespace App\Support;

/**
 * The 3D picture of an emoji (public/images/icons), for the places that show
 * it big: Icon::url('💰'). In running text the script on every page does it
 * by itself (partials/icons). What has no emoji goes by the name of its picture
 * among Zedville's own: Icon::url('washer') is a washing machine.
 */
class Icon
{
    public static function url(string $emoji): ?string
    {
        if (preg_match('/^[a-z-]+$/', $emoji)) {
            return PlacePicture::url('holistonomy', $emoji);
        }
        $codes = array_map('mb_ord', mb_str_split(trim($emoji)));
        $codes = array_filter($codes, fn ($c) => $c !== 0xFE0F && ! ($c >= 0x1F3FB && $c <= 0x1F3FF));
        $file = 'images/icons/' . implode('-', array_map('dechex', $codes)) . '.webp';

        return $codes && is_file(public_path($file)) ? asset($file) : null;
    }
}
