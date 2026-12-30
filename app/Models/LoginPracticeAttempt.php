<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

class LoginPracticeAttempt extends Model
{
    use OfASchool;

    public const REACH = ['student_id' => 'person'];

    protected $fillable = ['student_id', 'month_number', 'score', 'total', 'completed_at'];

    protected $casts = ['completed_at' => 'datetime'];
}
