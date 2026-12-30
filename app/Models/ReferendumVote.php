<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

class ReferendumVote extends Model
{
    use OfASchool;

    public const REACH = ['student_id' => 'person'];

    protected $table = 'referendum_votes';

    public $timestamps = false;

    protected $fillable = [

        'referendum_id',

        'student_id',

        'vote',

        'created_at',

        'answers', // what the student said could happen (App\Services\ReferendumActivity)

        'thought_at',

    ];

    protected $casts = ['answers' => 'array', 'thought_at' => 'datetime'];

    public function referendum()
    {
        return $this->belongsTo(Referendum::class);
    }

}