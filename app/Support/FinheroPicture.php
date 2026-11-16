<?php

namespace App\Support;

/**
 * A FinHero task's picture (Daniel, 2026-11-15: "intenta que todas tengan
 * imágenes; más tarde quiero crear imágenes con otros programas y te los
 * daré"): public/images/finhero/<task>/<name>.<type>, in the student's
 * language when there is a copy for it (prices/apples.es.svg). A webp, png or
 * jpg put in the folder wins over the svg drawn for now, so a new picture
 * only has to be dropped in with the same name.
 */
class FinheroPicture
{
    private const PHOTOS = ['webp', 'png', 'jpg', 'jpeg'];

    public static function url(string $task, string $name, ?string $locale = null): ?string
    {
        $names = array_unique([$name . '.' . ($locale ?? app()->getLocale()), $name]);
        foreach ([...self::PHOTOS, 'svg'] as $type) {
            foreach ($names as $file) {
                $path = 'images/finhero/' . $task . '/' . $file . '.' . $type;
                if (is_file(public_path($path))) {
                    return asset($path) . '?v=' . filemtime(public_path($path));
                }
            }
        }

        return null;
    }
}
