<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

class PetitionSignature extends Model
{
    use OfASchool;

    public const REACH = ['student_id' => 'person'];

    protected $table = 'petition_signatures';

    public $timestamps = false;

    protected $fillable = [

        'petition_id',

        'student_id',

        'created_at',

    ];

    public function petition()
    {
        return $this->belongsTo(Petition::class);
    }

}