<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * The schools a Super Admin looks after (Daniel, 2026-12-30: "each admin would handle about 20 school. If this superadmin enters, he
 * will only see his schools"): the ones that say so in school_domains.super_admin_id. It is kept in three places, so that a page that
 * forgets about it shows less and never more: every model that belongs to a school, a class or a person has it by itself
 * (App\Models\Concerns\OfASchool), a query without a model goes through keep(), and what a form or an address names is looked at
 * before the page (App\Http\Middleware\WithinReach). Nobody else has a limit here: the Owner looks after every school, and the
 * school's own people have theirs in each page, from before.
 */
class Reach
{
    private const KEPT = 'reach-schools';

    /** @return array<int, string>|null the schools of the Super Admin who asks; null when whoever asks has no limit here */
    public static function schools(): ?array
    {
        // hasUser: while the account itself is being read there is nobody yet, and in a command there never is
        $user = Auth::hasUser() ? Auth::user() : null;
        if (!$user instanceof User || !$user->isLimited()) {
            return null;
        }
        $kept = request()->attributes->get(self::KEPT, []);
        if (!isset($kept[$user->id])) {
            // as text: most of the tables keep the school's number as text
            $kept[$user->id] = DB::table('school_domains')->where('super_admin_id', $user->id)->orderBy('id')->pluck('id')->map(fn ($id) => (string) $id)->all();
            request()->attributes->set(self::KEPT, $kept);
        }

        return $kept[$user->id];
    }

    /** A school has been made, given to somebody else or deleted: look again. */
    public static function forget(): void
    {
        request()->attributes->remove(self::KEPT);
    }

    /** Whether whoever asks looks after this school. */
    public static function has($school): bool
    {
        $schools = self::schools();

        return $schools === null || in_array((string) $school, $schools, true);
    }

    /** Whether a class, a grade, a person or a school is of a school of whoever asks. */
    public static function holds(string $kind, $id): bool
    {
        $schools = self::schools();
        if ($schools === null) {
            return true;
        }

        return $kind === 'school' ? in_array((string) $id, $schools, true) : self::of($kind, $schools)->where('id', (int) $id)->exists();
    }

    /** A query without a model, only with the rows of the schools of whoever asks: by their school, or by their class, grade or person. */
    public static function keep($query, string $column = 'sid', string $kind = 'school')
    {
        $schools = self::schools();

        return $schools === null ? $query : $query->whereIn($column, self::ids($kind, $schools));
    }

    /**
     * What waits for an answer (petitions, quotes): the Owner is asked only for the schools nobody else looks after, and for the one
     * being managed. The rest waits for its Super Admin, whose questions are limited already.
     */
    public static function waiting($query, User $user, string $column = 'sid')
    {
        return !$user->isOwner() ? $query : $query->whereIn($column, DB::table('school_domains')->whereNull('super_admin_id')
            ->when(session('selected_school'), fn ($q, $school) => $q->orWhere('id', $school))->pluck('id')->map(fn ($id) => (string) $id)->all());
    }

    /** What goes in a `where … in`: the schools themselves, or their classes, grades or people (with whoever asks). */
    public static function ids(string $kind, array $schools)
    {
        return match ($kind) {
            'school' => $schools,
            'mine' => [Auth::id()],
            default => self::of($kind, $schools)->select('id'),
        };
    }

    private static function of(string $kind, array $schools)
    {
        return match ($kind) {
            'class' => DB::table('classes')->whereIn('sid', $schools),
            'grade' => DB::table('grades')->whereIn('sid', $schools),
            'person' => DB::table('users')->where(fn ($q) => $q->whereIn('sid', $schools)->orWhere('id', Auth::id())),
        };
    }
}
