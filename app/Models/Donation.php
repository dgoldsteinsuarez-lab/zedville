<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    use HasFactory;

    protected $table = 'donations';

    protected $fillable = [
        'user_id',
        'npo_name',
        'account_no',
        'amount',
        'transaction_ref'
    ];

    protected $casts = [
        'amount' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}