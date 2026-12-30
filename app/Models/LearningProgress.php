<?php

namespace App\Models;

use App\Models\Concerns\OfASchool;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/** A student's pieces of one activity of App\Support\Learning: piece => [when, right at the first try]. */
class LearningProgress extends Model
{
    use OfASchool;

    public const REACH = ['student_id' => 'person'];

    protected $table = 'learning_progress';

    protected $fillable = ['student_id', 'activity', 'pieces', 'completed_at'];

    protected $casts = ['pieces' => 'array', 'completed_at' => 'datetime'];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /** The pieces done, all of them or since a moment. */
    public function done(?Carbon $since = null): Collection
    {
        return collect($this->pieces ?: [])->filter(fn ($piece) => !$since || $piece[0] >= $since->toDateTimeString());
    }

    /** How many of them were right at the first try. */
    public function right(?Carbon $since = null): int
    {
        return $this->done($since)->filter(fn ($piece) => $piece[1])->count();
    }
}
