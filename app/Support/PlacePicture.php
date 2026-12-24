<?php

namespace App\Support;

/**
 * The picture of a place with its own page (the Money Factory, the Tax
 * Office, the Vocational Training Centre): public/images/<place>/scene.webp,
 * png or jpg, or null until there is one. The file's date goes in the address,
 * so a new picture shows at once instead of the one the browser kept.
 *
 * A picture with words on it (City Hall's doors) has one file per language:
 * scene.es.webp is used in Spanish, and scene.en.webp where the language has
 * none of its own.
 */
class PlacePicture
{
    public static function url(string $place, string $name = 'scene'): ?string
    {
        foreach ([$name . '.' . app()->getLocale(), $name, $name . '.en'] as $file) {
            foreach (['webp', 'png', 'jpg'] as $type) {
                $path = "images/{$place}/{$file}.{$type}";
                if (is_file(public_path($path))) {
                    return asset($path) . '?v=' . filemtime(public_path($path));
                }
            }
        }

        return null;
    }
}
