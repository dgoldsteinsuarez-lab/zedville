<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

/**
 * A line in what a student has bought, sold or received in Zedville's market: with their own zeds, or in the basket they
 * practise with. What they have today is worked out from these lines. Written only through App\Services\Investments.
 */
class InvestmentMove extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    protected $fillable = ['user_id', 'practice', 'kind', 'place', 'units', 'price', 'amount', 'cost', 'fee', 'pace', 'period', 'account', 'moved_at'];

    protected $casts = [
        'practice' => 'boolean',
        'units' => 'float',
        'price' => 'float',
        'amount' => 'float',
        'cost' => 'float',
        'fee' => 'float',
        'period' => 'integer',
        'moved_at' => 'datetime',
    ];
}
