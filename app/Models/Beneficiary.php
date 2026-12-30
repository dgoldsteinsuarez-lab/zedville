<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    use HasFactory;

    protected $fillable = [
        'user_id',
        'sid',
        'name',
        'bank',
        'account_number',
        'sort_code',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
