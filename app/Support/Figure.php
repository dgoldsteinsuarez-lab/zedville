<?php

namespace App\Support;

/**
 * Draws a Library figure (App\Support\LibraryFigures) as an inline SVG chart, in the student's language: every
 * text goes through ct('library') and every number is written the way the language writes it (App\Support\Money).
 *
 * The forms: 'line' (numbers on both axes, one or two series, marked points), 'bars' (horizontal, each label over
 * its bar, signed values in two colours around zero), 'columns' (vertical, stacked in up to two parts) and 'market'
 * (supply and demand, with the equilibrium and any shortage or surplus).
 *
 * Every text is 15 units high in a 440-unit-wide drawing that is never shown narrower than 352 px (80 %), so no
 * student text is under 12 px. Colours: the app's green, then blue and orange (checked for colour blindness);
 * blue and red for values above and below zero; grey for what is context.
 */
class Figure
{
    public const WIDTH = 440;
    private const FONT = 15;
    public const COLORS = [1 => '#00A47D', 2 => '#2a78d6', 3 => '#eb6834', 'gray' => '#B9C6C1', 'pos' => '#2a78d6', 'neg' => '#e34948'];
    private const INK = '#0F2A22';
    private const MUTED = '#5E7069';
    private const GRID = '#E3EAE7';
    private const AXIS = '#B7C4BF';

    /** The whole figure: its title, a legend when there are two series or parts, the chart, a note and the data as a table. */
    public static function html(array $figure): string
    {
        [$svg, $height, $legend, $rows] = match ($figure['type']) {
            'line' => self::line($figure),
            'bars' => self::bars($figure),
            'columns' => self::columns($figure),
            'market' => self::market($figure),
        };
        $title = self::t($figure['title']);
        $html = '<figure class="zl-fig"><figcaption class="zl-fig-title">' . $title . '</figcaption>';
        if (count($legend) > 1) {
            $html .= '<ul class="zl-fig-legend">';
            foreach ($legend as [$name, $color, $shape]) {
                $html .= '<li><span class="zl-fig-key is-' . $shape . '" style="background:' . $color . '" aria-hidden="true"></span>' . $name . '</li>';
            }
            $html .= '</ul>';
        }
        $html .= '<div class="zl-fig-scroll"><svg class="zl-fig-svg" viewBox="0 0 ' . self::WIDTH . ' ' . $height . '" role="img" aria-label="' . $title . '">'
            . $svg . '</svg></div>';
        // the note explains: not for hybrid classes ("no es necesario explicar, solo informar")
        if (!empty($figure['note']) && !Hybrid::on()) {
            $html .= '<p class="zl-fig-note">' . self::t($figure['note']) . '</p>';
        }
        // the numbers for a screen reader (the chart itself is an image to it)
        $html .= '<table class="sr-only"><caption>' . $title . '</caption><tbody>';
        foreach ($rows as [$label, $value]) {
            $html .= '<tr><th scope="row">' . $label . '</th><td>' . $value . '</td></tr>';
        }

        return $html . '</tbody></table></figure>';
    }

    // ---- the forms ----

    private static function line(array $f): array
    {
        [$left, $right, $top, $bottom] = [56, self::WIDTH - 28, 34, 206];
        $height = $bottom + 48;
        [$x, $y] = self::scales($f, $left, $right, $top, $bottom);
        $svg = self::axes($f, $x, $y, $left, $right, $top, $bottom);

        // a shaded area between two series (the Lorenz curve's gap to the line of equality)
        if (isset($f['fill_between'])) {
            [$a, $b] = $f['fill_between'];
            $points = array_merge($f['series'][$a]['points'], array_reverse($f['series'][$b]['points']));
            $svg .= '<polygon points="' . implode(' ', array_map(fn ($p) => self::n($x($p[0])) . ',' . self::n($y($p[1])), $points)) . '" fill="'
                . self::color($f['series'][$b]['color']) . '" fill-opacity="0.12"/>';
        }
        $legend = $rows = [];
        foreach ($f['series'] as $series) {
            $color = self::color($series['color']);
            $name = self::t($series['name']);
            $path = implode(' ', array_map(fn ($p) => self::n($x($p[0])) . ',' . self::n($y($p[1])), $series['points']));
            $svg .= '<polyline points="' . $path . '" fill="none" stroke="' . $color . '" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"><title>'
                . $name . '</title></polyline>';
            $end = end($series['points']);
            if (empty($series['no_dot'])) {
                $svg .= self::dot($x($end[0]), $y($end[1]), $color, $name . colon() . ' ' . self::value($end[1], $f['y']['unit'] ?? 'plain', $f['y']['decimals'] ?? 0));
            }
            if (isset($series['label_at'])) {
                [$lx, $ly] = $series['label_at'];
                $svg .= self::text($x($lx), $y($ly) + match ($series['side'] ?? 'above') { 'above' => -10, 'middle' => 5, default => 22 }, $name, $series['anchor'] ?? 'end', true);
            }
            $legend[] = [$name, $color, 'line'];
            $rows[] = [$name, implode(colon(';') . ' ', array_map(fn ($p) => self::value($p[0], $f['x']['unit'] ?? 'plain', $f['x']['decimals'] ?? 0) . ' → '
                . self::value($p[1], $f['y']['unit'] ?? 'plain', $f['y']['decimals'] ?? 0), $series['points']))];
        }
        $svg .= self::marks($f, $x, $y);

        return [$svg, $height, $legend, $rows];
    }

    private static function bars(array $f): array
    {
        $rows = $f['rows'];
        $values = array_column($rows, 'value');
        $hasNegative = min($values) < 0;
        $reference = $f['reference'] ?? null;
        $top = $reference ? 30 : 6;
        [$left, $right] = [$hasNegative ? 64 : 6, self::WIDTH - 86];
        $low = min(0, min($values));
        $high = max(0, max($values), $reference['value'] ?? 0);
        $x = fn ($v) => $left + ($v - $low) / (($high - $low) ?: 1) * ($right - $left);
        $rowHeight = 50;
        $height = $top + count($rows) * $rowHeight + 4;
        $unit = $f['unit'] ?? 'plain';
        $decimals = $f['decimals'] ?? 0;

        // zero and the reference: lines behind the bars only, never through a row's label
        $svg = '';
        foreach (array_keys($rows) as $i) {
            $band = [$top + $i * $rowHeight + 21, $top + $i * $rowHeight + 45];
            if ($hasNegative) {
                $svg .= '<line x1="' . self::n($x(0)) . '" y1="' . $band[0] . '" x2="' . self::n($x(0)) . '" y2="' . $band[1] . '" stroke="' . self::AXIS . '" stroke-width="1"/>';
            }
            if ($reference) {
                $svg .= '<line x1="' . self::n($x($reference['value'])) . '" y1="' . $band[0] . '" x2="' . self::n($x($reference['value'])) . '" y2="' . $band[1]
                    . '" stroke="' . self::MUTED . '" stroke-width="1.5"/>';
            }
        }
        $table = [];
        foreach ($rows as $i => $row) {
            $y0 = $top + $i * $rowHeight;
            $label = self::t($row['label']);
            $value = self::value($row['value'], $unit, $decimals, !empty($f['diverging']));
            $color = !empty($f['diverging']) ? self::COLORS[$row['value'] < 0 ? 'neg' : 'pos']
                : (isset($f['emphasis']) ? ($f['emphasis'] === $i ? self::COLORS[3] : self::COLORS['gray']) : self::COLORS[1]);
            $svg .= self::text(6, $y0 + 17, $label, 'start');
            $svg .= self::bar($x(0), $x($row['value']), $y0 + 25, 16, $color, true, $label . colon() . ' ' . $value);
            $tip = $row['value'] < 0 ? $x($row['value']) - 8 : max($x($row['value']), $x(0)) + 8;
            $svg .= self::text($tip, $y0 + 38, $value, $row['value'] < 0 ? 'end' : 'start', true);
            $table[] = [$label, $value];
        }
        if ($reference) {
            $svg .= self::text($x($reference['value']), 18, self::label($reference['label'], self::value($reference['value'], $unit, $decimals, !empty($f['diverging']))), 'middle', false, self::MUTED);
        }

        return [$svg, $height, [], $table];
    }

    private static function columns(array $f): array
    {
        $columns = $f['columns'];
        $parts = $f['parts'] ?? null;
        // a label of one line, or a list of lines
        $lines = max(array_map(fn ($c) => count((array) $c['label']), $columns));
        [$left, $right, $top] = [10, self::WIDTH - 10, 30];
        $bottom = 196;
        $height = $bottom + 8 + $lines * 19 + (isset($f['x_label']) ? 22 : 0);
        $totals = array_map(fn ($c) => array_sum((array) ($c['parts'] ?? $c['value'])), $columns);
        $max = $f['max'] ?? max($totals);
        $y = fn ($v) => $bottom - $v / ($max ?: 1) * ($bottom - $top);
        $slot = ($right - $left) / count($columns);
        $width = min(44, $slot * 0.5);
        $unit = $f['unit'] ?? 'plain';
        $decimals = $f['decimals'] ?? 0;

        $svg = '<line x1="' . $left . '" y1="' . $bottom . '" x2="' . $right . '" y2="' . $bottom . '" stroke="' . self::AXIS . '" stroke-width="1"/>';
        $table = [];
        foreach ($columns as $i => $column) {
            $cx = $left + $slot * ($i + 0.5);
            $labelLines = array_map(fn ($line) => self::t($line), (array) $column['label']);
            $label = implode(' ', $labelLines);
            $values = (array) ($column['parts'] ?? $column['value']);
            $base = 0;
            $shown = array_values(array_filter(array_keys($values), fn ($k) => $values[$k] > 0));
            foreach ($values as $k => $v) {
                if ($v <= 0) {
                    continue;
                }
                $color = $parts ? self::color($parts[$k]['color'])
                    : (isset($f['emphasis']) ? ($f['emphasis'] === $i ? self::COLORS[1] : self::COLORS['gray']) : self::COLORS[1]);
                $isTop = $k === end($shown);
                // a 2px gap between stacked parts
                $svg .= self::column($cx - $width / 2, $width, $y($base + $v), $y($base) - ($base > 0 ? 2 : 0), $color, $isTop,
                    ($parts ? self::t($parts[$k]['name']) . colon() . ' ' : '') . self::value($v, $unit, $decimals));
                $base += $v;
            }
            $svg .= self::text($cx, $y($totals[$i]) - 8, self::value($totals[$i], $unit, $decimals), 'middle', true);
            foreach ($labelLines as $n => $line) {
                $svg .= self::text($cx, $bottom + 20 + $n * 19, $line, 'middle');
            }
            $table[] = [$label, $parts
                ? implode(' + ', array_map(fn ($k) => self::t($parts[$k]['name']) . ' ' . self::value($values[$k], $unit, $decimals), array_keys($values)))
                    . ' = ' . self::value($totals[$i], $unit, $decimals)
                : self::value($totals[$i], $unit, $decimals)];
        }
        if (isset($f['x_label'])) {
            $svg .= self::text(self::WIDTH / 2, $height - 6, self::t($f['x_label']), 'middle', false, self::MUTED);
        }
        $legend = $parts ? array_map(fn ($p) => [self::t($p['name']), self::color($p['color']), 'box'], $parts) : [];

        return [$svg, $height, $legend, $table];
    }

    private static function market(array $f): array
    {
        [$left, $right, $top, $bottom] = [56, self::WIDTH - 28, 34, 206];
        $height = $bottom + 48;
        [$x, $y] = self::scales($f, $left, $right, $top, $bottom);
        $svg = self::axes($f, $x, $y, $left, $right, $top, $bottom);
        $line = fn ($points, $color) => '<line x1="' . self::n($x($points[0][0])) . '" y1="' . self::n($y($points[0][1])) . '" x2="' . self::n($x($points[1][0]))
            . '" y2="' . self::n($y($points[1][1])) . '" stroke="' . $color . '" stroke-width="2.5" stroke-linecap="round"/>';
        $demand = self::t('Demand');
        $supply = self::t('Supply');
        $svg .= $line($f['demand'], self::COLORS[2]) . $line($f['supply'], self::COLORS[3]);
        // each name over the top end of its line, where nothing else is: demand at its start, supply at its end
        $svg .= self::text($x($f['demand'][0][0]), $y($f['demand'][0][1]) - 10, $demand, 'start', true);
        $svg .= self::text($x($f['supply'][1][0]), $y($f['supply'][1][1]) - 10, $supply, 'end', true);

        $rows = [[$demand, self::points($f['demand'], $f)], [$supply, self::points($f['supply'], $f)]];
        foreach ($f['gaps'] ?? [] as $gap) {
            $gy = self::n($y($gap['price']));
            $svg .= '<line x1="' . self::n($x($gap['from'])) . '" y1="' . $gy . '" x2="' . self::n($x($gap['to'])) . '" y2="' . $gy . '" stroke="' . self::INK
                . '" stroke-width="1.5" marker-start="url(#zl-arrow)" marker-end="url(#zl-arrow)"/>';
            $text = self::label($gap['label'], self::value($gap['to'] - $gap['from'], 'plain', 0));
            $svg .= self::text(($x($gap['from']) + $x($gap['to'])) / 2, $y($gap['price']) + (($gap['side'] ?? 'below') === 'below' ? 20 : -8), $text, 'middle');
            $rows[] = [$text, self::value($gap['price'], $f['y']['unit'] ?? 'plain', $f['y']['decimals'] ?? 0)];
        }
        $svg = '<defs><marker id="zl-arrow" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse"><path d="M0,0 L10,5 L0,10 z" fill="'
            . self::INK . '"/></marker></defs>' . $svg . self::marks($f, $x, $y);
        foreach ($f['marks'] ?? [] as $mark) {
            $rows[] = [self::label($mark['label'], ''), self::value($mark['x'], 'plain', 0) . ' → ' . self::value($mark['y'], $f['y']['unit'] ?? 'plain', $f['y']['decimals'] ?? 0)];
        }

        return [$svg, $height, [[$demand, self::COLORS[2], 'line'], [$supply, self::COLORS[3], 'line']], $rows];
    }

    // ---- the parts ----

    private static function scales(array $f, float $left, float $right, float $top, float $bottom): array
    {
        $x = fn ($v) => $left + ($v - $f['x']['min']) / ($f['x']['max'] - $f['x']['min']) * ($right - $left);
        $y = fn ($v) => $bottom - ($v - $f['y']['min']) / ($f['y']['max'] - $f['y']['min']) * ($bottom - $top);

        return [$x, $y];
    }

    /** Hairline gridlines, the tick numbers and both axis names (the y one over the plot, never turned). */
    private static function axes(array $f, callable $x, callable $y, float $left, float $right, float $top, float $bottom): string
    {
        $svg = '';
        foreach ($f['y']['ticks'] as $tick) {
            $ty = self::n($y($tick));
            $svg .= '<line x1="' . $left . '" y1="' . $ty . '" x2="' . $right . '" y2="' . $ty . '" stroke="' . ($tick == $f['y']['min'] ? self::AXIS : self::GRID) . '" stroke-width="1"/>'
                . self::text($left - 8, $y($tick) + 5, self::value($tick, 'plain', $f['y']['decimals'] ?? 0), 'end', false, self::MUTED);
        }
        foreach ($f['x']['ticks'] as $tick) {
            $svg .= self::text($x($tick), $bottom + 20, self::value($tick, 'plain', $f['x']['decimals'] ?? 0), 'middle', false, self::MUTED);
        }
        $svg .= self::text(6, 18, self::t($f['y']['label']), 'start', false, self::MUTED);
        $svg .= self::text($right, $bottom + 42, self::t($f['x']['label']), 'end', false, self::MUTED);

        return $svg;
    }

    /** Marked points: a dot with its label (or only the label, when 'dot' is false). */
    private static function marks(array $f, callable $x, callable $y): string
    {
        $svg = '';
        foreach ($f['marks'] ?? [] as $mark) {
            $text = self::label($mark['label'], isset($mark['value']) ? self::value($mark['value'], $f['y']['unit'] ?? 'plain', $f['y']['decimals'] ?? 0) : '');
            if ($mark['dot'] ?? true) {
                $svg .= self::dot($x($mark['x']), $y($mark['y']), self::INK, $text);
            }
            $dy = match ($mark['side'] ?? 'above') { 'above' => -12, 'middle' => 5, default => 24 };
            $dx = match ($mark['anchor'] ?? 'middle') { 'start' => 12, 'end' => -12, default => 0 };
            $svg .= self::text($x($mark['x']) + $dx, $y($mark['y']) + $dy, $text, $mark['anchor'] ?? 'middle', true);
        }

        return $svg;
    }

    /** A horizontal bar from $from to $to: its end away from zero rounded (4 units), square at zero. */
    private static function bar(float $from, float $to, float $y, float $h, string $color, bool $round, string $title): string
    {
        $r = min(4, abs($to - $from));
        if (abs($to - $from) < 0.5) {
            return '';
        }
        $d = $to > $from
            ? 'M' . self::n($from) . ',' . self::n($y) . 'H' . self::n($to - $r) . 'Q' . self::n($to) . ',' . self::n($y) . ' ' . self::n($to) . ',' . self::n($y + $r)
                . 'V' . self::n($y + $h - $r) . 'Q' . self::n($to) . ',' . self::n($y + $h) . ' ' . self::n($to - $r) . ',' . self::n($y + $h) . 'H' . self::n($from) . 'Z'
            : 'M' . self::n($from) . ',' . self::n($y) . 'H' . self::n($to + $r) . 'Q' . self::n($to) . ',' . self::n($y) . ' ' . self::n($to) . ',' . self::n($y + $r)
                . 'V' . self::n($y + $h - $r) . 'Q' . self::n($to) . ',' . self::n($y + $h) . ' ' . self::n($to + $r) . ',' . self::n($y + $h) . 'H' . self::n($from) . 'Z';

        return '<path d="' . $d . '" fill="' . $color . '"><title>' . $title . '</title></path>';
    }

    /** A column (or a stacked part of one) from $yBottom up to $yTop, rounded on top when it is the top part. */
    private static function column(float $x, float $w, float $yTop, float $yBottom, string $color, bool $roundTop, string $title): string
    {
        if ($yBottom - $yTop < 0.5) {
            return '';
        }
        $r = $roundTop ? min(4, $yBottom - $yTop) : 0;
        $d = 'M' . self::n($x) . ',' . self::n($yBottom) . 'V' . self::n($yTop + $r) . 'Q' . self::n($x) . ',' . self::n($yTop) . ' ' . self::n($x + $r) . ',' . self::n($yTop)
            . 'H' . self::n($x + $w - $r) . 'Q' . self::n($x + $w) . ',' . self::n($yTop) . ' ' . self::n($x + $w) . ',' . self::n($yTop + $r) . 'V' . self::n($yBottom) . 'Z';

        return '<path d="' . $d . '" fill="' . $color . '"><title>' . $title . '</title></path>';
    }

    /** A point: 8 units across, with a 2-unit ring of the background so it stands out where it meets a line. */
    private static function dot(float $x, float $y, string $color, string $title): string
    {
        return '<circle cx="' . self::n($x) . '" cy="' . self::n($y) . '" r="5" fill="' . $color . '" stroke="#F7FAF9" stroke-width="2"><title>' . $title . '</title></circle>';
    }

    private static function text(float $x, float $y, string $text, string $anchor, bool $bold = false, string $color = self::INK): string
    {
        return '<text x="' . self::n($x) . '" y="' . self::n($y) . '" text-anchor="' . $anchor . '" font-size="' . self::FONT . '"' . ($bold ? ' font-weight="700"' : '')
            . ' fill="' . $color . '">' . $text . '</text>';
    }

    // ---- words and numbers ----

    /** A text of the figure, in the student's language, escaped. */
    private static function t(string $english): string
    {
        return e(ct('library', $english));
    }

    /** A text with ":value" in it, filled in. */
    private static function label(string $english, string $value): string
    {
        return str_replace(':value', $value, self::t($english));
    }

    /** A number as the student's language writes it: zeds, a percentage or plain; with its sign when $signed. */
    public static function value(float $v, string $unit, int $decimals = 0, bool $signed = false): string
    {
        $number = Money::number(abs($v), $decimals);
        $sign = $v < 0 ? '−' : ($signed && $v > 0 ? '+' : '');
        $en = app()->getLocale() === 'en';

        return $sign . match ($unit) {
            'zeds' => $en ? 'Ƶ ' . $number : $number . "\u{00A0}Ƶ",
            'percent' => $en ? $number . '%' : $number . "\u{00A0}%",
            default => $number,
        };
    }

    private static function points(array $points, array $f): string
    {
        return implode(colon(';') . ' ', array_map(fn ($p) => self::value($p[0], 'plain', 0) . ' → ' . self::value($p[1], $f['y']['unit'] ?? 'plain', $f['y']['decimals'] ?? 0), $points));
    }

    private static function color(int|string $slot): string
    {
        return self::COLORS[$slot] ?? self::COLORS[1];
    }

    private static function n(float $v): string
    {
        return rtrim(rtrim(number_format($v, 1, '.', ''), '0'), '.');
    }
}
