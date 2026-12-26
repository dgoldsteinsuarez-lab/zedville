<?php

namespace App\Models;

use App\Support\Wellbeing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * An article or a video that an admin added to City Hall's Wellbeing Room; or, with an "item" ("article:sleep"),
 * one of Zedville's own (App\Support\Wellbeing) that an admin took out (status = false).
 */
class WellbeingPost extends Model
{
    use HasFactory;

    protected $table = 'wellbeing_posts';

    protected $fillable = [
        'item',
        'title',
        'short_description',
        'content',
        'type',
        'category',
        'language',
        'youtube_url',
        'link_url',
        'read_time',
        'featured',
        'status',
        'published_at',
        'created_by'
    ];

    protected $casts = [
        'featured' => 'boolean',
        'status' => 'boolean',
        'published_at' => 'datetime',
    ];

    /** The ones an admin wrote. */
    public function scopeOwn(Builder $query): Builder
    {
        return $query->whereNull('item');
    }

    /** Those a student who reads in this language sees. */
    public function scopeOnShow(Builder $query, ?string $language = null): Builder
    {
        return $query->own()->where('status', 1)
            ->where(fn ($q) => $q->whereNull('language')->orWhere('language', $language ?? app()->getLocale()));
    }

    /** Zedville's articles and videos that were taken out. */
    public static function off(): array
    {
        return self::whereNotNull('item')->where('status', false)->pluck('item')->all();
    }

    /** The id of its video on YouTube; null if the address isn't YouTube's. */
    public function youtubeId(): ?string
    {
        return $this->type === 'video' ? Wellbeing::youtubeId($this->youtube_url) : null;
    }

    /** Whose page the link goes to, as people say it: "www.who.int/…" is "who.int". */
    public function linkName(): ?string
    {
        $host = parse_url((string) $this->link_url, PHP_URL_HOST);

        return $host ? preg_replace('/^www\./', '', $host) : null;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
