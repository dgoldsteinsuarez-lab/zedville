<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

class UserLoginSession extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    public $timestamps = false;

    protected $fillable = ['user_id', 'ip_address', 'user_agent', 'device_hash', 'created_at'];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
