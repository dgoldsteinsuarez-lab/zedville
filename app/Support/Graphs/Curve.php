<?php

namespace App\Support\Graphs;

use Closure;

/**
 * A curve of an economics graph (App\Support\Graphs), y from x, on a square from 0 to 100: where it is, where it
 * meets another one, and the same curve moved to one side. The drawings are worked out from it, so the dotted lines
 * always start where two curves really cross.
 */
class Curve
{
    public function __construct(private Closure $f, public float $from, public float $to)
    {
    }

    /** The straight line through two points, and only between them. */
    public static function line(float $x1, float $y1, float $x2, float $y2): self
    {
        return new self(fn ($x) => $y1 + ($y2 - $y1) * ($x - $x1) / ($x2 - $x1), min($x1, $x2), max($x1, $x2));
    }

    public function y(float $x): float
    {
        return ($this->f)($x);
    }

    /** Where it is at a height: for a curve that only goes up, or only goes down. */
    public function x(float $y): float
    {
        return self::root(fn ($x) => $this->y($x) - $y, $this->from, $this->to);
    }

    /** The point where it crosses another curve: [x, y]. */
    public function meet(self $other): array
    {
        $x = self::root(fn ($x) => $this->y($x) - $other->y($x), max($this->from, $other->from), min($this->to, $other->to));

        return [$x, $this->y($x)];
    }

    /** The same curve further to the right ($dx) or higher ($dy), kept inside the drawing. */
    public function move(float $dx, float $dy = 0): self
    {
        $f = fn ($x) => $this->y($x - $dx) + $dy;
        $from = max(2, $this->from + $dx);
        $to = min(96, $this->to + $dx);
        while ($from < $to && ($f($from) > 97 || $f($from) < 6)) {
            $from += .5;
        }
        while ($to > $from && ($f($to) > 97 || $f($to) < 6)) {
            $to -= .5;
        }

        return new self($f, $from, $to);
    }

    /** The same curve, only between two places. */
    public function between(float $from, float $to): self
    {
        return new self($this->f, $from, $to);
    }

    /** @return array<int, array{float, float}> */
    public function points(int $n = 48): array
    {
        return array_map(function ($i) use ($n) {
            $x = $this->from + ($this->to - $this->from) * $i / $n;

            return [$x, $this->y($x)];
        }, range(0, $n));
    }

    private static function root(Closure $f, float $low, float $high): float
    {
        $sign = $f($low) <=> 0;
        for ($i = 0; $i < 60; $i++) {
            $middle = ($low + $high) / 2;
            if (($f($middle) <=> 0) === $sign) {
                $low = $middle;
            } else {
                $high = $middle;
            }
        }

        return ($low + $high) / 2;
    }
}
