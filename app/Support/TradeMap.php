<?php

namespace App\Support;

/**
 * The map of the trade routes game (App\Support\TradeRoutes): where each thing leaves from and the way it takes. Ships
 * follow the real sea lanes, through Gibraltar, Suez, Panama and Malacca or around Africa; lorries go by land and planes
 * straight. Everything is written as [longitude, latitude] and comes out in the units of the map the page draws
 * (public/images/holistonomy/world-map.js, made by tools/pictures/world-map.py in the Natural Earth projection).
 */
class TradeMap
{
    /** Where the pins go: the port, the city or the land it grows in. "BR.wax" is only for that part. The letter says on which side its name fits. */
    private const PORTS = [
        'BD' => [90.4, 23.8, 't'], 'BJ' => [2.3, 7.4, 'l'], 'BR' => [-47, -22.5, 'l'], 'BR.wax' => [-40, -5.2, 'l'], 'CA' => [-73.6, 45.5, 't'], 'CI' => [-6.8, 7.2, 'l'],
        'CN' => [120.3, 31.4, 't'], 'CN.screen' => [114, 22.8, 'b'], 'CN.magnets' => [114.9, 25.9, 't'], 'DE' => [9.8, 52, 't'], 'EC' => [-79.7, -2.1, 'l'], 'ES' => [-3.7, 40.4, 'l'],
        'GH' => [-.4, 7.2, 'r'], 'IN' => [75.5, 21.2, 'l'], 'IN.dye' => [79.2, 11.6, 'l'], 'IN.home' => [79.8, 13, 'l'], 'IT' => [9.2, 45.5, 'b'], 'IT.nuts' => [8.1, 44.7, 't'],
        'JP' => [139.4, 36, 't'], 'KR' => [127.4, 36.9, 't'], 'MX' => [-96.8, 17.3, 'l'], 'MX.sugar' => [-96.4, 19, 'l'], 'PE' => [-76.8, -12.2, 'l'], 'TR' => [28.9, 41, 't'], 'TR.nuts' => [38, 40.7, 'r'],
        'TW' => [121, 24, 'b'], 'US' => [-122.8, 44.9, 'b'],
    ];

    /** Stretches that several ways share. */
    private const LANES = [
        'gibraltar' => [[-9.8, 36.1], [-5.6, 35.95], [0, 36.6], [4.4, 38], [6.9, 41.2], [8.9, 44]],
        'panama' => [[-80.4, 5.6], [-79.5, 8.9], [-79.8, 9.7]],
        'china' => [[122.4, 30.6], [122.3, 28], [119.9, 24.6], [114.5, 17.5], [110.6, 10.5], [107, 4.6], [104.6, 1.2], [101, 2.9], [97.3, 5.9]],
        'suez' => [[80.6, 5.3], [62, 10.8], [51.5, 12.9], [44.6, 12.1], [43.1, 12.9], [39.8, 17.5], [35.6, 25], [33.6, 28], [32.5, 29.9], [32.3, 31.5], [27, 33.6], [20, 35.4], [13, 36.9], [11, 38.6], [10.4, 42.2], [9.2, 44]],
        'cape' => [[80.6, 4.6], [62, -10], [46, -29], [32, -34], [25, -35.6], [18, -35.4], [11, -27], [0, -9], [-11, 4], [-18.9, 14], [-17.8, 24], [-12.5, 32]],
        'bengal' => [[94.6, 6.4], [90.6, 10.5], [90.6, 17], [91.2, 21.4]],
        'africa' => [[19, -36.3], [27, -35.6], [46, -29.5], [66, -13], [82, 2.4], [88.4, 13], [91.1, 21.2]],
        'lawrence' => [[-59.8, 47.4], [-63.6, 48.8], [-66.8, 49.4], [-70, 47.7]],
    ];

    /** The way from each place: by sea or by land, point by point, with the stretches by their name. A plane needs none. */
    private const WAYS = [
        'BR.wax>IT' => [[-37.6, -2.9], [-33.6, 5], [-26.4, 18.4], [-18.4, 30], 'gibraltar'],
        'PE>IT' => [[-78.6, -11], [-82, -6], [-82, -1], 'panama', [-76.5, 13], [-67.9, 18.3], [-64, 21], [-45, 30], [-20, 35.6], 'gibraltar'],
        'MX>IT' => [[-94.9, 19], [-88, 23.6], [-83.4, 24], [-80, 25.2], [-77.6, 29], [-62, 34], [-38, 37.4], [-18, 36.9], 'gibraltar'],
        'ES>IT' => [[1.9, 42], [4.8, 44]],
        'CN>IT' => ['china', 'suez'],
        'CN>IT.cape' => ['china', 'cape', 'gibraltar'],
        'TR>IT' => [[23, 42.9], [16, 45.7]],
        'DE>IT' => [[8.6, 48.6]],
        'CI>CA' => [[-6, 4.1], [-9.6, 3.4], [-15.5, 7.5], [-24, 18], [-39, 34], [-53, 44.2], 'lawrence'],
        'GH>CA' => [[-1.4, 4], [-5, 2.7], [-9.8, 2.2], [-16.4, 7], [-25, 17.4], [-40, 33.4], [-53.4, 43.8], 'lawrence'],
        'EC>CA' => [[-81.4, -2.8], [-81.9, 0], 'panama', [-76.8, 15], [-74.2, 19.9], [-73.2, 23.4], [-68.6, 34], [-61, 43.2], 'lawrence'],
        'BR>CA' => [[-45.4, -24.4], [-38.6, -19.4], [-33.7, -7.6], [-38, 3], [-47, 16], [-55, 33], [-57, 43.4], 'lawrence'],
        'MX.sugar>CA' => [[-98.6, 25.8], [-95.5, 33.4], [-87, 39.6], [-79.6, 43.4]],
        'TR.nuts>CA' => [[37.4, 41.7], [31.6, 42], [29.1, 41.2], [26.8, 40.3], [25.2, 39.2], [24.4, 37.6], [22.4, 35.8], [16, 36], [11.2, 37.5], [5, 37.7], [0, 36.6], [-5.6, 35.95], [-9.8, 36.6], [-25, 42], [-43, 45], [-53.6, 45.4], 'lawrence'],
        'IT.nuts>CA' => [[8.9, 44], [6.9, 41.2], [4.4, 38], [0, 36.6], [-5.6, 35.95], [-9.8, 36.6], [-25, 42], [-43, 45], [-53.6, 45.4], 'lawrence'],
        'US>CA' => [[-112, 46.6], [-97, 47], [-84.6, 46.4]],
        'IN>BD' => [[82, 22.8]],
        'IN.dye>BD' => [[80.9, 12.8], [84.4, 15.6], [88.6, 19.4], [91, 21.4]],
        'BR>BD' => [[-45.4, -24.4], [-30, -33], [0, -37.2], 'africa'],
        'BJ>BD' => [[2.6, 5.6], [4.6, -2], [7.6, -18], [13.4, -32], 'africa'],
        'CN>BD' => ['china', 'bengal'],
        'JP>BD' => [[139.9, 34.6], [136, 32.8], [130, 29.4], [122.6, 23.2], [120.4, 20], [114.4, 14], [110, 8.6], [107, 4.6], [104.6, 1.2], [101, 2.9], [97.3, 5.9], 'bengal'],
    ];

    /** A place's pin: ['x', 'y', 'side']. */
    public static function pin(string $place, string $part = ''): array
    {
        [$lon, $lat, $side] = self::PORTS["$place.$part"] ?? self::PORTS[$place];
        [$x, $y] = self::project($lon, $lat);

        return ['x' => $x, 'y' => $y, 'side' => $side];
    }

    /** The way a part takes to the factory: ['d' => an SVG path, 'box' => the corners of what it covers]. "cape": around Africa. */
    public static function way(string $place, string $part, string $home, string $by, string $around = ''): array
    {
        $end = self::PORTS["$home.home"] ?? self::PORTS[$home];
        $start = self::PORTS["$place.$part"] ?? self::PORTS[$place];
        $route = self::WAYS["$place.$part>$home"] ?? self::WAYS["$place>$home" . ($around ? ".$around" : '')] ?? [];
        $points = [$start];
        foreach ($route as $step) {
            array_push($points, ...(is_string($step) ? self::LANES[$step] : [$step]));
        }
        $points[] = $end;
        $points = array_map(fn ($point) => self::project($point[0], $point[1]), $points);

        return ['d' => $by === 'plane' ? self::arc($points[0], $points[1]) : self::smooth($points),
            'box' => [min(array_column($points, 0)), min(array_column($points, 1)) - ($by === 'plane' ? 120 : 0), max(array_column($points, 0)), max(array_column($points, 1))]];
    }

    /** Whether the ships and the lorries of this way are drawn: a test asks for each one. */
    public static function knows(string $place, string $part, string $home): bool
    {
        return isset(self::WAYS["$place.$part>$home"]) || isset(self::WAYS["$place>$home"]);
    }

    /** Longitude and latitude in the map's units: the same sum as tools/pictures/world-map.py. */
    public static function project(float $lon, float $lat): array
    {
        [$l, $p] = [deg2rad($lon), deg2rad($lat)];
        $p2 = $p * $p;
        $p4 = $p2 * $p2;
        $x = $l * (0.8707 - 0.131979 * $p2 + $p4 * (-0.013791 + $p4 * (0.003971 * $p2 - 0.001529 * $p4)));
        $y = $p * (1.007226 + $p2 * (0.015085 + $p4 * (-0.044475 + 0.028874 * $p2 - 0.005916 * $p4)));

        return [(int) round(5000 + $x * 1700), (int) round(2600 - $y * 1700)];
    }

    /** A soft line through every point. */
    private static function smooth(array $points): string
    {
        $path = 'M' . implode(' ', $points[0]);
        for ($i = 0; $i < count($points) - 1; $i++) {
            [$a, $b, $c, $d] = [$points[max(0, $i - 1)], $points[$i], $points[$i + 1], $points[min(count($points) - 1, $i + 2)]];
            // a short stretch beside a long one bends only as much as it is long, so that no line makes a loop
            $soft = fn ($from, $to, $by) => min(1, hypot($c[0] - $b[0], $c[1] - $b[1]) * 2 / max(1, hypot($to[0] - $from[0], $to[1] - $from[1]))) * $by / 6;
            [$one, $two] = [$soft($a, $c, 1), $soft($b, $d, 1)];
            $path .= sprintf('C%d %d %d %d %d %d', $b[0] + ($c[0] - $a[0]) * $one, $b[1] + ($c[1] - $a[1]) * $one, $c[0] - ($d[0] - $b[0]) * $two, $c[1] - ($d[1] - $b[1]) * $two, $c[0], $c[1]);
        }

        return $path;
    }

    /** A plane's way: one bend to the north. */
    private static function arc(array $from, array $to): string
    {
        $far = hypot($to[0] - $from[0], $to[1] - $from[1]);

        return sprintf('M%d %dQ%d %d %d %d', $from[0], $from[1], ($from[0] + $to[0]) / 2, ($from[1] + $to[1]) / 2 - $far * .22, $to[0], $to[1]);
    }
}
