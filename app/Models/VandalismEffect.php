<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

/** What the «Broken windows» referendum cost a student (App\Services\BrokenWindows). */
class VandalismEffect extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    protected $fillable = ['referendum_id', 'user_id', 'kind', 'amount', 'emergency_id'];

    protected $casts = ['amount' => 'float'];
}
