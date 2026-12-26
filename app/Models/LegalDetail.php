<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Who runs Zedville, as the law asks to say on a website and in the contract with each school: one row, written in
 * Admin > Users > Privacy and contracts. While something is missing the legal pages say so, and never make it up.
 */
class LegalDetail extends Model
{
    protected $fillable = ['name', 'address', 'country', 'tax_id', 'updated_by'];

    public static function current(): self
    {
        return self::query()->orderBy('id')->first() ?? new self();
    }

    public function isComplete(): bool
    {
        return $this->name && $this->address && $this->country && config('zedville.contact_email');
    }
}
