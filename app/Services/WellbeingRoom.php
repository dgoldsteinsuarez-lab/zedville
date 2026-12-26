<?php

namespace App\Services;

use App\Models\WellbeingPost;
use App\Support\Wellbeing;

/**
 * What a student finds in City Hall's Wellbeing Room: for each topic, the articles and videos an admin added, the
 * newest first, and then Zedville's own (App\Support\Wellbeing), except the ones that were taken out.
 */
class WellbeingRoom
{
    /** topic => ['articles' => [...], 'videos' => [...]]; a topic with nothing to show isn't there. */
    public function topics(): array
    {
        $off = WellbeingPost::off();
        $own = WellbeingPost::onShow()->latest('id')->get()->groupBy('category');
        $room = [];

        foreach (array_keys(Wellbeing::TOPICS) as $topic) {
            $posts = $own->get($topic, collect());
            $on = fn (string $type, array $keys) => array_values(array_filter($keys, fn ($key) => !in_array("$type:$key", $off, true)));

            $has = [
                'articles' => array_merge(
                    $posts->where('type', 'article')->map(fn ($post) => $this->article($post))->values()->all(),
                    array_map(fn ($key) => Wellbeing::article($key), $on('article', Wellbeing::articles($topic)))
                ),
                'videos' => array_merge(
                    $posts->where('type', 'video')->map(fn ($post) => $this->video($post))->values()->all(),
                    array_map(fn ($key) => Wellbeing::video($key), $on('video', Wellbeing::videos($topic)))
                ),
            ];
            if ($has['articles'] || $has['videos']) {
                $room[$topic] = $has;
            }
        }

        return $room;
    }

    private function article(WellbeingPost $post): array
    {
        return [
            'key' => 'own-' . $post->id,
            'topic' => $post->category,
            'tool' => null,
            'title' => $post->title,
            'lead' => $post->short_description,
            'text' => $post->content,
            'source' => $post->linkName(),
            'url' => $post->link_url,
        ];
    }

    private function video(WellbeingPost $post): array
    {
        $id = $post->youtubeId();

        return [
            'key' => 'own-' . $post->id,
            'topic' => $post->category,
            'title' => $post->title,
            'icon' => null,
            'channel' => $post->short_description,
            'length' => $post->read_time,
            'subtitled' => false,
            'embed' => $id ? Wellbeing::player($id) : null,
            'watch' => $post->youtube_url,
        ];
    }
}
