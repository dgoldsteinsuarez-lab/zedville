<?php

namespace App\Models\Concerns;

use App\Support\Reach;
use Illuminate\Database\Eloquent\Builder;

/**
 * A row that belongs to a school, a class, a grade or a person: a Super Admin only reads and changes those of their schools, on any
 * page, without the page having to remember it (App\Support\Reach). The model says by which columns in its constant REACH, column =>
 * school, class, grade, person or mine (the row's own person). Tests\Feature\Admin\ReachTest checks that no table is forgotten.
 */
trait OfASchool
{
    public static function bootOfASchool(): void
    {
        static::addGlobalScope('reach', function (Builder $query) {
            if (($schools = Reach::schools()) !== null) {
                $query->where(fn (Builder $q) => static::within($q, $schools));
            }
        });
    }

    /** The rows of these schools. */
    protected static function within(Builder $query, array $schools): void
    {
        foreach (static::REACH as $column => $kind) {
            $query->orWhereIn($query->qualifyColumn($column), Reach::ids($kind, $schools));
        }
    }

    /** Of any school, whoever asks: for what has to be the only one in Zedville (an e-mail, a code). */
    public static function anywhere(): Builder
    {
        return static::withoutGlobalScope('reach');
    }
}
