<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use App\Support\Legal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * The contract about the students' data between a school and Zedville (article 28 GDPR; Daniel, 2026-12-26), behind a
 * private link: whoever signs for the school reads it and accepts it there, without an account. The text is kept
 * exactly as it was accepted, and the same link shows it for ever. It comes from the school's form, or is made for a
 * school created by hand (Admin > Schools and classes > Privacy and contracts).
 */
class SchoolContract extends Model
{
    use OfASchool;

    /** Until it has a school, a contract is of whoever has its form. */
    public const REACH = ['school_id' => 'school', 'school_form_id' => 'form'];

    protected static function within(Builder $query, array $schools): void
    {
        $query->whereIn('school_contracts.school_id', $schools)
            ->orWhere(fn ($q) => $q->whereNull('school_contracts.school_id')->whereIn('school_contracts.school_form_id', SchoolForm::query()->select('id')));
    }

    protected $fillable = ['token', 'school_id', 'school_form_id', 'language', 'school_name', 'school_address', 'signer_name', 'signer_position',
        'signer_email', 'dpo', 'version', 'document', 'document_hash', 'accepted_at', 'ended_at'];

    protected $casts = ['accepted_at' => 'datetime', 'ended_at' => 'datetime'];

    /** What the school says about itself, in the first annex. */
    public const PARTY = ['school_name', 'school_address', 'signer_name', 'signer_position', 'signer_email', 'dpo'];

    /** The one of a school that has answered its form: until it is signed, with the name and in the language it answered with. */
    public static function ofForm(SchoolForm $form, string $language): self
    {
        $contract = self::where('school_form_id', $form->id)->latest('id')->first() ?? new self(['token' => Str::random(40), 'school_form_id' => $form->id]);
        if (!$contract->isSigned()) {
            $contract->fill(['school_name' => $form->answers['school']['name'] ?? $form->name, 'language' => $language])->save();
        }

        return $contract;
    }

    /** The school's last one, or a link for a new one: it has none, or signed an older version, which stays as it is. */
    public static function ofSchool(SchoolDomain $school): self
    {
        $last = self::where('school_id', $school->id)->latest('id')->first();
        if ($last && !$last->isOld()) {
            return $last;
        }

        return self::create(['token' => Str::random(40), 'school_id' => $school->id, 'school_form_id' => $last->school_form_id ?? null,
            'language' => $last->language ?? self::languageOf($school)] + ($last ? $last->only(self::PARTY) : ['school_name' => $school->school_name]));
    }

    /** Whether a school has a contract with Zedville: without one, no real students. */
    public static function signedBy(int $school): bool
    {
        return self::where('school_id', $school)->whereNotNull('accepted_at')->exists();
    }

    /** The language most of its classes have Zedville in. */
    private static function languageOf(SchoolDomain $school): string
    {
        return SchoolClass::where('sid', $school->id)->pluck('default_language')->filter()->countBy()->sortDesc()->keys()->first() ?? 'en';
    }

    public function school()
    {
        return $this->belongsTo(SchoolDomain::class, 'school_id');
    }

    public function form()
    {
        return $this->belongsTo(SchoolForm::class, 'school_form_id');
    }

    /** Who sees how the students feel, for the letter to the families: the tutors too if the school wants it, since this is where the families accept it. */
    public function mood(): string
    {
        $asked = $this->form->answers['school']['mood'] ?? null;

        return $asked === 'tutor' ? 'tutor' : $this->school->mood ?? $asked ?? 'class';
    }

    /** What the school already said in its form, to write it only once. */
    public function suggested(string $field): ?string
    {
        $school = $this->form->answers['school'] ?? [];

        return $this->{$field} ?? match ($field) {
            'signer_email' => $school['contact_email'] ?? null,
            'signer_name' => $school['contact_name'] ?? null,
            default => null,
        };
    }

    public function isSigned(): bool
    {
        return (bool) $this->accepted_at;
    }

    /** Zedville's own details are in it too: until they are written there is nothing to sign. */
    public function canBeSigned(): bool
    {
        return !$this->isSigned() && LegalDetail::current()->isComplete();
    }

    /** The school has signed, and Zedville's contract has changed since then. */
    public function isOld(): bool
    {
        return $this->isSigned() && $this->version !== Legal::VERSION;
    }

    /** @param array<string, ?string> $party self::PARTY */
    public function sign(array $party, string $language): void
    {
        abort_unless($this->canBeSigned(), 409);
        $this->fill(array_intersect_key($party, array_flip(self::PARTY)) + ['language' => $language, 'version' => Legal::VERSION, 'accepted_at' => now()]);
        $this->document = Legal::contractHtml($this, $language);
        $this->document_hash = hash('sha256', $this->document);
        $this->save();
    }

    public function link(string $page = 'contract', array $query = []): string
    {
        return route('legal.school.' . $page, ['token' => $this->token] + $query);
    }

    /** What to send to whoever signs, in the contract's language. */
    public function message(): string
    {
        return __('legal.sign.message', ['link' => $this->link()], $this->language);
    }
}
