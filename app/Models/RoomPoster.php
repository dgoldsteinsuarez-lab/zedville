<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A picture an admin hung in the poster room, for one school (sid) or for all; or, with a poster_key, one of
 * Zedville's own posters (App\Support\Posters) that an admin took down (active = false).
 */
class RoomPoster extends Model
{
    use HasFactory;

    protected $table = 'room_poster';

    protected $fillable = [
        'user_id',
        'sid',
        'poster_key',
        'poster_name',
        'poster_image',
        'active',
    ];

    protected $casts = ['active' => 'boolean'];

    /** The pictures uploaded by an admin. */
    public function scopeUploaded(Builder $query): Builder
    {
        return $query->whereNull('poster_key');
    }

    /** Those a school sees: its own and the ones for every school. */
    public function scopeForSchool(Builder $query, $sid): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('sid')->when($sid, fn ($q) => $q->orWhere('sid', $sid)));
    }

    /** Zedville's posters that were taken down. */
    public static function off(): array
    {
        return self::whereNotNull('poster_key')->where('active', false)->pluck('poster_key')->all();
    }

    public function picture(): string
    {
        return asset('public/uploads/room_poster/' . $this->poster_image);
    }
}
