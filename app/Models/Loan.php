<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

/** A student's personal loan (App\Services\LoanService), with its instalments. */
class Loan extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    protected $fillable = ['user_id', 'sid', 'amount', 'months', 'tae', 'instalment', 'interest_total', 'status', 'cancel_until', 'closed_at'];

    protected $casts = ['cancel_until' => 'date', 'closed_at' => 'datetime'];

    public function instalments()
    {
        return $this->hasMany(LoanInstalment::class)->orderBy('number');
    }
}
