<?php

namespace App\Support\Graphs;

use App\Support\Hybrid;

/**
 * One economics graph, drawn as an SVG: two axes, curves with their name at the end, dotted lines to the axes, coloured
 * areas and the arrow that says which way things move; or, without axes, boxes joined by arrows. Everything is placed on
 * a square from 0 to 100 (App\Support\Graphs\Curve). The names of the curves and the axes are in lang/<locale>/graphs.php
 * ('l'), in the language to learn in a hybrid class: "D_1" is the name of D with a small 1.
 *
 * Colours: blue what buyers want (demand, benefit, revenue), orange what it costs (supply, cost), green the third
 * curve (average cost, long-run supply), navy marginal revenue. Before a change, the curve is dashed and paler.
 */
class Plot
{
    private const W = 460;

    private const H = 356;

    private const LEFT = 54;

    private const TOP = 34;

    private const WIDE = 350;

    private const HIGH = 270;

    private const TONES = ['blue' => '#1F6FC4', 'orange' => '#DB5A0A', 'green' => '#0E9A70', 'navy' => '#1B2F5B', 'grey' => '#475569', 'ink' => '#0F2A22'];

    /** The paler one: before a change, or the private curve next to the social one. */
    private const SOFT = ['blue' => '#6FA3DE', 'orange' => '#EE9358', 'green' => '#5DBF9F', 'navy' => '#7583A3', 'grey' => '#94A3B8', 'ink' => '#7E968D'];

    private const AREAS = ['blue' => ['#1F6FC4', .2], 'orange' => ['#F6B73C', .38], 'green' => ['#0E9A70', .22], 'red' => ['#D9381E', .32], 'grey' => ['#475569', .16]];

    /** How wide the letters of the names are, for one hundred of size; the others are like an "n". */
    private const LETTERS = ['A' => 68, 'B' => 64, 'C' => 75, 'D' => 71, 'E' => 59, 'G' => 74, 'I' => 30, 'K' => 67, 'L' => 54, 'M' => 86, 'N' => 73, 'O' => 76, 'P' => 65, 'R' => 67, 'S' => 67, 'T' => 61, '=' => 75, ' ' => 20, 'i' => 30, 'l' => 28, 'm' => 92, 'r' => 41, 't' => 44, '1' => 45, "\u{200B}" => 0];

    private array $back = [];

    private array $lines = [];

    private array $front = [];

    private float $axis = 0;

    /** $x and $y: the names of the axes ('' is none, under columns that have their own); without them it is a drawing of boxes and arrows. */
    public function __construct(private ?string $x = null, private ?string $y = null)
    {
    }

    // ── What is drawn ───────────────────────────────────────────────

    /**
     * A curve and its name at one end. $with: 'soft' paler, 'dash' dashed, 'at' where the name goes ('end', 'start'
     * or 'top'), 'dx' and 'dy' to move it, 'wide' the line's width.
     */
    public function curve(Curve $curve, ?string $name, string $tone = 'blue', array $with = []): self
    {
        return $this->path($curve->points(), $name, $tone, $with);
    }

    /** A line straight up, as a supply that can't change. */
    public function up(float $x, ?string $name, string $tone = 'orange', array $with = []): self
    {
        return $this->path([[$x, $with['from'] ?? 0], [$x, $with['to'] ?? 95]], $name, $tone, $with + ['at' => 'top']);
    }

    /** A line across, as the world price. */
    public function across(float $y, ?string $name, string $tone = 'grey', array $with = []): self
    {
        return $this->path([[$with['from'] ?? 0, $y], [$with['to'] ?? 95, $y]], $name, $tone, $with);
    }

    /** Any line through points. */
    public function path(array $points, ?string $name, string $tone, array $with = []): self
    {
        $soft = !empty($with['soft']);
        $colour = ($soft ? self::SOFT : self::TONES)[$tone];
        $d = 'M' . implode('L', array_map(fn ($p) => $this->at($p[0], $p[1]), $points));
        $this->lines[] = '<path d="' . $d . '" fill="none" stroke="' . $colour . '" stroke-width="' . ($with['wide'] ?? ($soft ? 3.2 : 4)) . '" stroke-linecap="round" stroke-linejoin="round"'
            . (!empty($with['dash']) || $soft && ($with['dash'] ?? true) ? ' stroke-dasharray="9 7"' : '') . '/>';
        if ($name !== null) {
            $at = $with['at'] ?? 'end';
            [$x, $y] = $at === 'start' ? $points[0] : end($points);
            [$dx, $dy, $anchor] = ['end' => [7, 5, 'start'], 'start' => [-7, 5, 'end'], 'top' => [0, -9, 'middle'], 'under' => [0, 20, 'middle']][$at];
            $this->front[] = $this->text($this->px($x) + $dx + ($with['dx'] ?? 0), $this->py($y) + $dy + ($with['dy'] ?? 0), $name, 'c', $with['anchor'] ?? $anchor);
        }

        return $this;
    }

    /** From a point, dotted lines to the axes with their names on them; null leaves one out. */
    public function guide(float $x, float $y, ?string $below = null, ?string $left = null): self
    {
        $line = fn ($d) => '<path d="' . $d . '" fill="none" stroke="#5E7069" stroke-width="1.8" stroke-dasharray="2 5" stroke-linecap="round"/>';
        if ($below !== null) {
            $this->back[] = $line('M' . $this->at($x, $y) . 'L' . $this->at($x, 0));
            $this->front[] = $below === '' ? '' : $this->text($this->px($x), $this->py(0) + 21, $below, 'a', 'middle');
        }
        if ($left !== null) {
            $this->back[] = $line('M' . $this->at($x, $y) . 'L' . $this->at(0, $y));
            $this->front[] = $left === '' ? '' : $this->text(self::LEFT - 9, $this->py($y) + 5, $left, 'a', 'end');
        }

        return $this;
    }

    /** Numbers or names on an axis: [place => what it says]. */
    public function ticks(string $axis, array $ticks): self
    {
        foreach ($ticks as $at => $says) {
            $this->front[] = $axis === 'x'
                ? '<path d="M' . $this->px($at) . ' ' . $this->py(0) . 'v6" stroke="#0F2A22" stroke-width="2"/>' . $this->text($this->px($at), $this->py(0) + 22, (string) $says, 'a', 'middle')
                : '<path d="M' . self::LEFT . ' ' . $this->py($at) . 'h-6" stroke="#0F2A22" stroke-width="2"/>' . $this->text(self::LEFT - 10, $this->py($at) + 5, (string) $says, 'a', 'end');
        }

        return $this;
    }

    /** Thin lines across and up, to read the numbers. */
    public function grid(array $x, array $y): self
    {
        foreach ($x as $at) {
            array_unshift($this->back, '<path d="M' . $this->at($at, 0) . 'V' . $this->py(97) . '" stroke="#E3ECE8" stroke-width="1.5"/>');
        }
        foreach ($y as $at) {
            array_unshift($this->back, '<path d="M' . $this->at(0, $at) . 'H' . $this->px(97) . '" stroke="#E3ECE8" stroke-width="1.5"/>');
        }

        return $this;
    }

    public function dot(float $x, float $y, ?string $name = null, float $dx = 11, float $dy = -9): self
    {
        $this->front[] = '<circle cx="' . $this->px($x) . '" cy="' . $this->py($y) . '" r="6.5" fill="#0F2A22" stroke="#fff" stroke-width="2.5"/>'
            . ($name === null ? '' : $this->text($this->px($x) + $dx, $this->py($y) + $dy, $name, 'c', $dx < 0 ? 'end' : ($dx == 0 ? 'middle' : 'start')));

        return $this;
    }

    /** A coloured area between these points; $name writes something inside, at the middle of its points or at $at. */
    public function area(array $points, string $tone, ?string $name = null, ?array $at = null): self
    {
        [$colour, $see] = self::AREAS[$tone];
        $this->back[] = '<path d="M' . implode('L', array_map(fn ($p) => $this->at($p[0], $p[1]), $points)) . 'Z" fill="' . $colour . '" fill-opacity="' . $see . '"/>';
        if ($name !== null) {
            [$x, $y] = $at ?? [array_sum(array_column($points, 0)) / count($points), array_sum(array_column($points, 1)) / count($points)];
            $this->front[] = $this->text($this->px($x), $this->py($y) + 5, $name, 'c', 'middle');
        }

        return $this;
    }

    /** The area between two curves, from one place to another. */
    public function gap(Curve $over, Curve $under, float $from, float $to, string $tone): self
    {
        return $this->area(array_merge($over->between($from, $to)->points(24), array_reverse($under->between($from, $to)->points(24))), $tone);
    }

    /** The arrow of a change. */
    public function arrow(float $x1, float $y1, float $x2, float $y2, string $tone = 'ink', float $wide = 3.4): self
    {
        $this->front[] = $this->arrowPath($this->px($x1), $this->py($y1), $this->px($x2), $this->py($y2), self::TONES[$tone], $wide);

        return $this;
    }

    /** An arrow along a curve, a little to one side of it. */
    public function along(Curve $curve, float $from, float $to, float $dx = 5, float $dy = 5): self
    {
        $points = array_map(function ($i) use ($curve, $from, $to, $dx, $dy) {
            $x = $from + ($to - $from) * $i / 12;

            return [$this->px($x + $dx), $this->py($curve->y($x) + $dy)];
        }, range(0, 12));
        [$x1, $y1] = $points[10];
        [$x2, $y2] = $points[12];
        $this->front[] = '<path d="M' . implode('L', array_map(fn ($p) => $p[0] . ' ' . $p[1], array_slice($points, 0, 12))) . '" fill="none" stroke="#0F2A22" stroke-width="3.4" stroke-linecap="round"/>'
            . $this->head($x1, $y1, $x2, $y2, '#0F2A22', 3.4);

        return $this;
    }

    /** What there is between two places, with an arrow at each end: a shortage, a gap. */
    public function span(float $x1, float $y1, float $x2, float $y2, ?string $name = null, float $dx = 0, float $dy = 20): self
    {
        [$ax, $ay, $bx, $by] = [$this->px($x1), $this->py($y1), $this->px($x2), $this->py($y2)];
        [$mx, $my] = [($ax + $bx) / 2, ($ay + $by) / 2];
        $this->front[] = $this->arrowPath($mx, $my, $bx, $by, '#0F2A22', 2.6) . $this->arrowPath($mx, $my, $ax, $ay, '#0F2A22', 2.6)
            . ($name === null ? '' : $this->text($mx + $dx, $my + $dy, $name, 'c', $dx > 0 ? 'start' : ($dx < 0 ? 'end' : 'middle')));

        return $this;
    }

    /** $wide: in lines of at most so many letters, with the last one at $y. */
    public function say(float $x, float $y, string $name, string $anchor = 'middle', string $kind = 'c', int $wide = 0): self
    {
        foreach (array_reverse($wide ? $this->wrap($name, $wide) : [$name]) as $i => $line) {
            $this->front[] = $this->text($this->px($x), $this->py($y) - 18 * $i, $line, $kind, $anchor);
        }

        return $this;
    }

    /**
     * A column from the axis up, made of one or more pieces: [[how high, its colour, 'soft' for a paler one], ...], with
     * what is under it and its number on top.
     */
    public function bar(float $x, array $pieces, ?string $below = null, ?string $above = null, float $wide = 58): self
    {
        $from = 0;
        foreach ($pieces as $i => $piece) {
            [$high, $tone, $soft] = $piece + [2 => null];
            [$left, $top, $foot] = [round($this->px($x) - $wide / 2, 1), $this->py($from + $high), $this->py($from) - ($i ? 2 : 0)];
            $round = $i === array_key_last($pieces) ? min(5, max(0, $foot - $top)) : 0;
            $this->lines[] = '<path d="M' . $left . ' ' . $foot . 'V' . ($top + $round) . 'q0 -' . $round . ' ' . $round . ' -' . $round . 'h' . ($wide - 2 * $round) . 'q' . $round . ' 0 ' . $round . ' ' . $round . 'V' . $foot . 'Z" fill="' . ($soft ? self::SOFT : self::TONES)[$tone] . '"/>';
            $from += $high;
        }
        if ($above !== null) {
            $this->front[] = $this->text($this->px($x), $this->py($from) - 9, $above, 'c', 'middle');
        }
        foreach ($below === null ? [] : $this->wrap($below, 17) as $i => $line) {
            $this->front[] = '<text class="zp-a" x="' . $this->px($x) . '" y="' . ($this->py(0) + 19 + 17 * $i) . '" text-anchor="middle">' . e($line) . '</text>';
        }

        return $this;
    }

    /** The axis across, higher up: for what can be above and below zero. */
    public function zero(float $y): self
    {
        $this->axis = $y;

        return $this;
    }

    /** A box with words in it. $tone: 'blue', 'orange', 'green', 'grey', 'ask', the one to work out, or 'off', crossed out. */
    public function box(float $x, float $y, string $name, string $tone = 'grey', float $wide = 96, float $high = 50): self
    {
        $look = ['blue' => ['#DCEBFA', '#1F6FC4'], 'orange' => ['#FFE9D3', '#DB5A0A'], 'green' => ['#D9F3E8', '#0E9A70'], 'grey' => ['#F1F5F4', '#7E968D'], 'red' => ['#FFE1D9', '#C2410C'], 'ask' => ['#FFF3C4', '#D69A00'], 'off' => ['#FFFFFF', '#B8C4BF']][$tone];
        [$cx, $cy] = [self::W * $x / 100, self::H * (1 - $y / 100)];
        $this->front[] = '<rect x="' . ($cx - $wide / 2) . '" y="' . ($cy - $high / 2) . '" width="' . $wide . '" height="' . $high . '" rx="13" fill="' . $look[0] . '" stroke="' . $look[1] . '" stroke-width="2.5"/>';
        $lines = $tone === 'ask' ? ['?'] : $this->wrap($name, (int) floor(($wide - 10) / 8));
        foreach ($lines as $i => $line) {
            $this->front[] = '<text class="zp-b" x="' . $cx . '" y="' . round($cy + 5 + ($i - (count($lines) - 1) / 2) * 16, 1) . '" text-anchor="middle"' . ($tone === 'ask' ? ' style="font-size:26px"' : '') . '>' . e($line) . '</text>';
        }
        if ($tone === 'off') {
            [$dx, $dy] = [$wide / 2 - 9, $high / 2 - 9];
            $this->front[] = '<path d="M' . ($cx - $dx) . ' ' . ($cy - $dy) . 'L' . ($cx + $dx) . ' ' . ($cy + $dy) . 'M' . ($cx + $dx) . ' ' . ($cy - $dy) . 'L' . ($cx - $dx) . ' ' . ($cy + $dy) . '" stroke="#D9381E" stroke-width="4" stroke-opacity=".75" stroke-linecap="round"/>';
        }

        return $this;
    }

    /** A country: its letter and, under it, what it has. */
    public function land(float $x, float $y, string $letter, string $tone = 'blue', ?string $has = null): self
    {
        [$cx, $cy] = [self::W * $x / 100, self::H * (1 - $y / 100)];
        [$fill, $line] = ['blue' => ['#DCEBFA', '#1F6FC4'], 'orange' => ['#FFE9D3', '#DB5A0A'], 'green' => ['#D9F3E8', '#0E9A70'], 'grey' => ['#F1F5F4', '#7E968D']][$tone];
        $this->front[] = '<rect x="' . ($cx - 32) . '" y="' . ($cy - 25) . '" width="64" height="50" rx="16" fill="' . $fill . '" stroke="' . $line . '" stroke-width="2.5"/>'
            . $this->text($cx, $cy + ($has === null ? 6 : -2), $letter, 'c', 'middle') . ($has === null ? '' : '<text class="zp-f" x="' . $cx . '" y="' . ($cy + 16) . '" text-anchor="middle">' . e($has) . '</text>');

        return $this;
    }

    /** Two that trade with each other: a line with an arrow at each end. */
    public function link(array $from, array $to, string $tone = 'green'): self
    {
        [$ax, $ay, $bx, $by] = [self::W * $from[0] / 100, self::H * (1 - $from[1] / 100), self::W * $to[0] / 100, self::H * (1 - $to[1] / 100)];
        [$mx, $my] = [($ax + $bx) / 2, ($ay + $by) / 2];
        $this->lines[] = $this->arrowPath($mx, $my, $bx, $by, self::TONES[$tone], 3.2) . $this->arrowPath($mx, $my, $ax, $ay, self::TONES[$tone], 3.2);

        return $this;
    }

    /** What goes together, with a line around it: $wall is one border for all of them. */
    public function frame(float $x1, float $y1, float $x2, float $y2, bool $wall = false): self
    {
        $this->back[] = '<rect x="' . round(self::W * $x1 / 100, 1) . '" y="' . round(self::H * (1 - $y2 / 100), 1) . '" width="' . round(self::W * ($x2 - $x1) / 100, 1) . '" height="' . round(self::H * ($y2 - $y1) / 100, 1) . '" rx="26" fill="#EFF9F5" stroke="#0E9A70" stroke-width="' . ($wall ? 6 : 2.4) . '"' . ($wall ? '' : ' stroke-dasharray="7 7"') . '/>';

        return $this;
    }

    /** Words anywhere in a drawing of boxes, in lines of at most $wide letters around their place. */
    public function note(float $x, float $y, string $name, int $wide = 17, string $anchor = 'middle', string $kind = 'f'): self
    {
        $lines = $this->wrap($name, $wide);
        foreach ($lines as $i => $line) {
            $this->front[] = '<text class="zp-' . $kind . '" x="' . round(self::W * $x / 100, 1) . '" y="' . round(self::H * (1 - $y / 100) + 5 + ($i - (count($lines) - 1) / 2) * 16, 1) . '" text-anchor="' . $anchor . '">' . e($line) . '</text>';
        }

        return $this;
    }

    /** A see-through circle with its name at [$nx, $ny], for what several things have in common; '?' is the one to work out. */
    public function disc(float $x, float $y, float $radius, string $tone, string $name, float $nx, float $ny): self
    {
        $this->back[] = '<circle cx="' . round(self::W * $x / 100, 1) . '" cy="' . round(self::H * (1 - $y / 100), 1) . '" r="' . $radius . '" fill="' . self::AREAS[$tone][0] . '" fill-opacity=".2" stroke="' . self::AREAS[$tone][0] . '" stroke-width="2.6"/>';

        return $this->note($nx, $ny, $name, 14, 'middle', $name === '?' ? 'q' : 'b');
    }

    /** An arrow between boxes, bent through a point if there is one, and what goes along it. */
    public function flow(array $from, array $to, ?string $name = null, ?array $at = null, string $tone = 'grey', ?array $through = null, string $anchor = 'middle'): self
    {
        $place = fn ($p) => [round(self::W * $p[0] / 100, 1), round(self::H * (1 - $p[1] / 100), 1)];
        [$a, $b] = [$place($from), $place($to)];
        $colour = self::TONES[$tone];
        if ($through) {
            $c = $place($through);
            $this->lines[] = '<path d="M' . implode(' ', $a) . 'Q' . implode(' ', $c) . ' ' . implode(' ', $b) . '" fill="none" stroke="' . $colour . '" stroke-width="3.2" stroke-linecap="round"/>'
                . $this->head($c[0], $c[1], $b[0], $b[1], $colour, 3.2);
        } else {
            $this->lines[] = $this->arrowPath($a[0], $a[1], $b[0], $b[1], $colour, 3.2);
        }
        if ($name !== null) {
            [$x, $y] = $at ? $place($at) : [($a[0] + $b[0]) / 2, ($a[1] + $b[1]) / 2];
            $lines = $name === '?' ? ['?'] : $this->wrap($name, 17);
            foreach ($lines as $i => $line) {
                $this->front[] = '<text class="zp-' . ($name === '?' ? 'q' : 'f') . '" x="' . $x . '" y="' . round($y + 5 + ($i - (count($lines) - 1) / 2) * 15, 1) . '" text-anchor="' . $anchor . '">' . e($line) . '</text>';
            }
        }

        return $this;
    }

    // ── The SVG ─────────────────────────────────────────────────────

    /** $small: a little one for a list, only the lines and the curves' names, bigger; without the room of the axes' names. */
    public function svg(bool $small = false, string $says = ''): string
    {
        $axes = '';
        if ($this->x !== null) {
            $floor = $this->py($this->axis);
            $axes = '<path d="M' . self::LEFT . ' ' . $this->py(0) . 'V' . (self::TOP - 12) . 'M' . self::LEFT . ' ' . $floor . 'H' . (self::LEFT + self::WIDE + 16) . '" fill="none" stroke="#0F2A22" stroke-width="2.8" stroke-linecap="round"/>'
                . $this->head(self::LEFT, self::TOP, self::LEFT, self::TOP - 14, '#0F2A22', 2.8) . $this->head(self::LEFT + self::WIDE, $floor, self::LEFT + self::WIDE + 18, $floor, '#0F2A22', 2.8)
                . $this->text(8, 14, $this->y, 't', 'start') . ($this->x === '' ? '' : $this->text(self::W - 4, $this->axis ? $floor + 21 : self::H - 6, $this->x, 't', 'end'));
        }

        return '<svg class="zp' . ($small ? ' is-small' : '') . '" viewBox="' . ($small && $axes ? '0 8 ' . self::W . ' ' . (self::H - 40) : '0 0 ' . self::W . ' ' . self::H) . '" role="img" aria-label="' . e($says) . '">'
            . implode('', $this->back) . $axes . implode('', $this->lines) . ($small ? $this->spread(implode('', $this->front)) : implode('', $this->front)) . '</svg>';
    }

    /**
     * In the little one the curves' names are almost twice as big: the ones that would leave the drawing or cover each
     * other move a little.
     */
    private function spread(string $front): string
    {
        $size = .32;
        preg_match_all('~<text class="zp-c" x="([-\d.]+)" y="([-\d.]+)" text-anchor="(\w+)">(.*?)</text>~u', $front, $found, PREG_SET_ORDER);
        $names = [];
        foreach ($found as [$whole, $x, $y, $anchor, $says]) {
            $wide = 0;
            foreach (preg_split('~(<tspan class="zp-s".*?</tspan>)~u', $says, -1, PREG_SPLIT_DELIM_CAPTURE) as $part) {
                foreach (mb_str_split(html_entity_decode(strip_tags($part))) as $letter) {
                    $wide += (self::LETTERS[$letter] ?? 62) * $size * (str_starts_with($part, '<') ? .73 : 1);
                }
            }
            $from = $x - ['start' => 0, 'middle' => $wide / 2, 'end' => $wide][$anchor];
            $names[] = ['whole' => $whole, 'x' => $x, 'y' => $y, 'from' => max(2, min($from, self::W + 6 - $wide)), 'was' => $from, 'wide' => $wide, 'to' => $y];
        }
        usort($names, fn ($a, $b) => [$b['to'], $a['from']] <=> [$a['to'], $b['from']]);
        // from the lowest up, each one with the ones under it
        foreach ($names as $i => $one) {
            for ($j = 0; $j < $i; $j++) {
                [$a, $b] = [$names[$i], $names[$j]];
                $over = min($a['from'] + $a['wide'], $b['from'] + $b['wide']) - max($a['from'], $b['from']) + 5;
                if ($over <= 5 || $b['to'] - $a['to'] >= 30) {
                    continue;
                }
                if ($b['to'] - $a['to'] < 5 && $over < 40) {   // side by side: a bit to each side
                    [$left, $right] = $a['from'] < $b['from'] ? [$i, $j] : [$j, $i];
                    $names[$right]['from'] = min($names[$right]['from'] + $over / 2, self::W + 6 - $names[$right]['wide']);
                    $names[$left]['from'] = $names[$right]['from'] - $names[$left]['wide'] - 5;
                } else {
                    $names[$i]['to'] = $b['to'] - 30;
                }
            }
        }
        foreach ($names as $one) {
            $moved = str_replace(['x="' . $one['x'] . '" y="' . $one['y'] . '"'], ['x="' . round($one['x'] + $one['from'] - $one['was'], 1) . '" y="' . round($one['to'], 1) . '"'], $one['whole']);
            $front = str_replace($one['whole'], $moved, $front);
        }

        return $front;
    }

    /** What a name says, in the student's language: "P_1" is P with a small 1. */
    public static function name(string $name): string
    {
        return self::written($name, fn ($small) => '<tspan class="zp-s" dy="5">' . $small . '</tspan><tspan dy="-5">&#8203;</tspan>');
    }

    /** The same name inside a sentence. */
    public static function label(string $name): string
    {
        return self::written($name, fn ($small) => '<sub>' . $small . '</sub>');
    }

    /** The whole name if the language has its own ("P_w" is "P_m" in Spanish), or its big letter with the same small one. */
    private static function written(string $name, callable $lower): string
    {
        if (str_contains($name, ' = ')) {
            return implode(' = ', array_map(fn ($part) => self::written($part, $lower), explode(' = ', $name)));
        }
        $says = fn ($key) => ($says = Hybrid::side(__('graphs.l.' . $key), 'target')) === 'graphs.l.' . $key ? null : $says;
        $whole = $says($name);
        [$word, $small] = explode('_', $whole ?? $name, 2) + [1 => null];

        return e($whole === null ? $says($word) ?? $word : $word) . ($small === null ? '' : $lower(e($small)));
    }

    private function text(float $x, float $y, string $name, string $kind, string $anchor): string
    {
        return '<text class="zp-' . $kind . '" x="' . round($x, 1) . '" y="' . round($y, 1) . '" text-anchor="' . $anchor . '">' . self::name($name) . '</text>';
    }

    /** A name in lines of at most $wide letters. */
    private function wrap(string $name, int $wide): array
    {
        $says = html_entity_decode(strip_tags(self::name($name)), ENT_QUOTES);
        $lines = [''];
        foreach (explode(' ', $says) as $word) {
            $last = array_key_last($lines);
            if ($lines[$last] !== '' && mb_strlen($lines[$last] . ' ' . $word) > $wide) {
                $lines[] = $word;
            } else {
                $lines[$last] = trim($lines[$last] . ' ' . $word);
            }
        }

        return $lines;
    }

    private function px(float $x): float
    {
        return round(self::LEFT + self::WIDE * $x / 100, 1);
    }

    private function py(float $y): float
    {
        return round(self::TOP + self::HIGH * (1 - $y / 100), 1);
    }

    private function at(float $x, float $y): string
    {
        return $this->px($x) . ' ' . $this->py($y);
    }

    private function arrowPath(float $x1, float $y1, float $x2, float $y2, string $colour, float $wide): string
    {
        $long = max(.1, hypot($x2 - $x1, $y2 - $y1));
        // the line stops inside its head
        [$x, $y] = [$x2 - ($x2 - $x1) / $long * $wide * 2, $y2 - ($y2 - $y1) / $long * $wide * 2];

        return '<path d="M' . round($x1, 1) . ' ' . round($y1, 1) . 'L' . round($x, 1) . ' ' . round($y, 1) . '" stroke="' . $colour . '" stroke-width="' . $wide . '" stroke-linecap="round"/>'
            . $this->head($x1, $y1, $x2, $y2, $colour, $wide);
    }

    /** The head of an arrow that comes from one point and ends at another. */
    private function head(float $x1, float $y1, float $x2, float $y2, string $colour, float $wide): string
    {
        $angle = atan2($y2 - $y1, $x2 - $x1);
        $side = fn ($turn, $long) => round($x2 - $long * cos($angle + $turn), 1) . ' ' . round($y2 - $long * sin($angle + $turn), 1);

        return '<path d="M' . round($x2, 1) . ' ' . round($y2, 1) . 'L' . $side(.46, $wide * 3.6) . 'L' . $side(0, $wide * 2.6) . 'L' . $side(-.46, $wide * 3.6) . 'Z" fill="' . $colour . '"/>';
    }
}
