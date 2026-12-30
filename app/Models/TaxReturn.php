<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

/** An automatic tax return of the Intermediate's youth tax (App\Services\YouthTax). */
class TaxReturn extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    protected $fillable = ['user_id', 'sid', 'school_year', 'income', 'withheld', 'due', 'refund', 'months', 'transaction_id', 'filed_at'];

    protected $casts = [
        'income' => 'float',
        'withheld' => 'float',
        'due' => 'float',
        'refund' => 'float',
        'months' => 'integer',
        'filed_at' => 'datetime',
    ];
}
