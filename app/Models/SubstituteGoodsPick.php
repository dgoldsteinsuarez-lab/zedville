<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

/**
 * Substitute Goods activity (Engagement badge, 2026-10-19). One item the
 * system auto-picked from a specific student's own basket for them to
 * substitute, for a given month - fully automatic, no admin/tutor
 * involvement.
 */
class SubstituteGoodsPick extends Model
{
    use OfASchool;

    public const REACH = ['student_id' => 'person'];

    protected $table = 'substitute_goods_picks';

    protected $fillable = ['student_id', 'supermarket_id', 'month', 'year'];
}
