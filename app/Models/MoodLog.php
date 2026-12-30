<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoodLog extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    use HasFactory;

    protected $fillable = [
        'user_id',
        'sid',
        'mood',
        'energy',
        'pleasantness',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

