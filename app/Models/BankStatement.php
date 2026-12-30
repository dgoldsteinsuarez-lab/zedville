<?php
namespace App\Models;

use App\Models\Concerns\OfASchool;
use Illuminate\Database\Eloquent\Model;

class BankStatement extends Model
{
    use OfASchool;

    public const REACH = ['user_id' => 'person'];

    protected $fillable = ['user_id','sid','month','year','statement_data','penalty_applied'];

    protected $casts = [
        'statement_data' => 'array',
        'penalty_applied' => 'boolean',
    ];
}
