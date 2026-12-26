<?php

namespace App\Console\Commands;

use App\Models\WellbeingPost;
use App\Support\Wellbeing;
use Illuminate\Console\Command;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Says which sources and videos of the Wellbeing Room no longer answer: Zedville's own (App\Support\Wellbeing), in
 * the four languages, and what an admin added. A page that is gone needs another source; some sites only refuse
 * programs, and those have to be opened by hand.
 */
class CheckWellbeingLinks extends Command
{
    protected $signature = 'wellbeing:links';

    protected $description = 'Says which sources and videos of the Wellbeing Room no longer answer';

    public function handle(): int
    {
        $names = [];
        foreach (Wellbeing::addresses() as $name => $url) {
            $names[$url][] = $name;
        }
        foreach (WellbeingPost::own()->get() as $post) {
            $url = $post->type === 'video' ? $post->youtube_url : $post->link_url;
            if ($url) {
                $names[$url][] = 'own: ' . $post->title;
            }
        }

        $found = ['gone' => [], 'look' => []];
        foreach (array_chunk(array_keys($names), 12) as $urls) {
            $answers = Http::pool(fn (Pool $pool) => array_map(fn ($url) => $pool
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; link check)', 'Accept' => 'text/html,*/*'])
                ->timeout(25)
                ->get(...$this->asks($url)), $urls));

            foreach ($urls as $i => $url) {
                $status = $answers[$i] instanceof Response ? $answers[$i]->status() : 0;
                if ($status >= 200 && $status < 300) {
                    continue;
                }
                $gone = in_array($status, [404, 410], true) || (Wellbeing::youtubeId($url) && in_array($status, [400, 401, 403], true));
                $found[$gone ? 'gone' : 'look'][] = [implode(', ', $names[$url]), $status ?: 'no answer', $url];
            }
        }

        $this->info(count($names) . ' addresses: ' . (count($names) - count($found['gone']) - count($found['look'])) . ' answer.');
        if ($found['gone']) {
            $this->error('Gone, or can no longer be shown here. They need another one:');
            $this->table(['Where', 'Answer', 'Address'], $found['gone']);
        }
        if ($found['look']) {
            $this->warn('Did not answer this program. Open them in a browser:');
            $this->table(['Where', 'Answer', 'Address'], $found['look']);
        }

        return $found['gone'] ? self::FAILURE : self::SUCCESS;
    }

    /** What to ask for: the page; for a video, what YouTube says to those who want to show it. */
    private function asks(string $url): array
    {
        $id = Wellbeing::youtubeId($url);

        return $id ? ['https://www.youtube.com/oembed', ['format' => 'json', 'url' => 'https://www.youtube.com/watch?v=' . $id]] : [$url];
    }
}
