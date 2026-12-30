<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Who runs Zedville, as the law asks to say on a website and in the contract with each school: one row, written in
 * Admin > Schools and classes > Privacy and contracts. It can be a person, or a company or an association (Daniel, 2026-12-26: "no
 * quiero poner mi nombre"): then the public pages have its name, its tax number and its registration, and whoever signs
 * for it is only named in the copy of the contract that each school keeps. While something is missing the legal pages
 * say that Zedville is being tested, and never make it up.
 */
class LegalDetail extends Model
{
    protected $fillable = ['kind', 'name', 'address', 'country', 'tax_id', 'registry', 'signer_name', 'signer_position', 'updated_by'];

    protected $attributes = ['kind' => 'person'];

    public static function current(): self
    {
        return self::query()->orderBy('id')->first() ?? new self();
    }

    public function isCompany(): bool
    {
        return $this->kind === 'company';
    }

    public function isComplete(): bool
    {
        return $this->name && $this->address && $this->country && config('zedville.contact_email')
            && (!$this->isCompany() || ($this->tax_id && $this->registry && $this->signer_name && $this->signer_position));
    }
}
