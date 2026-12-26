<?php

namespace App\Support\Graphs;

/**
 * A graph with real numbers on its axes: from the numbers to the drawing's square of 0 to 100. The graphs with numbers
 * are the ones a student reads something from (App\Support\Graphs, 'read').
 */
class Scale
{
    private const FULL = 92;

    /** $x and $y: the biggest number of each axis. */
    public function __construct(private float $x, private float $y)
    {
    }

    public function x(float $value): float
    {
        return $value / $this->x * self::FULL;
    }

    public function y(float $value): float
    {
        return $value / $this->y * self::FULL;
    }

    public function line(float $x1, float $y1, float $x2, float $y2): Curve
    {
        return Curve::line($this->x($x1), $this->y($y1), $this->x($x2), $this->y($y2));
    }

    /** @param array<int, array{float, float}> $points in the numbers of the axes */
    public function points(array $points): array
    {
        return array_map(fn ($p) => [$this->x($p[0]), $this->y($p[1])], $points);
    }

    /** The axes with a number every $dx and every $dy. */
    public function plot(string $x, string $y, float $dx, float $dy): Plot
    {
        $xs = range($dx, $this->x, $dx);
        $ys = range($dy, $this->y, $dy);

        return (new Plot($x, $y))->grid(array_map([$this, 'x'], $xs), array_map([$this, 'y'], $ys))
            ->ticks('x', $this->names($xs, 'x'))->ticks('y', $this->names($ys, 'y'));
    }

    private function names(array $values, string $axis): array
    {
        $names = [];
        foreach ($values as $value) {
            $names[(string) round($this->$axis($value), 2)] = \App\Support\Money::number($value, $value == round($value) ? 0 : 1);
        }

        return $names;
    }
}
