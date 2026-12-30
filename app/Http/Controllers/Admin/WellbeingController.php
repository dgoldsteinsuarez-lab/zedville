<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WellbeingPost;
use App\Support\Wellbeing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Admin > City and shops > Wellbeing Room, only for the Owner, as it is the same for every school: the articles and videos
 * an admin writes, and Zedville's own (App\Support\Wellbeing), which can be taken out one by one.
 */
class WellbeingController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(Auth::user()?->isOwner(), 403, 'Only the Owner of Zedville can change the Wellbeing Room.');

            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $languages = config('zedville.languages');
        $language = isset($languages[$request->query('lang')]) ? $request->query('lang') : 'en';

        return view('admin.wellbeing.index', [
            'posts' => WellbeingPost::own()->latest('id')->get(),
            'off' => WellbeingPost::off(),
            'languages' => $languages,
            'language' => $language,
            'topics' => collect(Wellbeing::TOPICS)->map(fn ($look, $topic) => [
                'articles' => array_map(fn ($key) => Wellbeing::article($key, $language), Wellbeing::articles($topic)),
                'videos' => array_map(fn ($key) => Wellbeing::video($key, $language), Wellbeing::videos($topic)),
            ]),
        ]);
    }

    /** Takes out one of Zedville's articles or videos ("article:sleep") or puts it back. */
    public function switchItem(Request $request)
    {
        $data = $request->validate([
            'item' => ['required', 'string', fn ($name, $value, $fail) => Wellbeing::exists($value) || $fail('Zedville has no such article or video.')],
            'on' => ['required', 'boolean'],
            'topic' => ['nullable', 'string', 'alpha'], // the part of the page to go back to
        ]);
        [$type, $key] = explode(':', $data['item']);

        WellbeingPost::updateOrCreate(['item' => $data['item']], [
            'title' => $type === 'article' ? Wellbeing::article($key, 'en')['title'] : Wellbeing::video($key, 'en')['title'],
            'type' => $type,
            'status' => (bool) $data['on'],
            'created_by' => Auth::id(),
        ]);

        return back()->withFragment('topic-' . ($data['topic'] ?? ''))->with('success', $data['on'] ? 'It is back in the Wellbeing Room.' : 'It is no longer in the Wellbeing Room. You can put it back whenever you want.');
    }

    public function create()
    {
        return view('admin.wellbeing.create', ['post' => new WellbeingPost(['type' => 'article', 'status' => true]), 'languages' => config('zedville.languages')]);
    }

    public function store(Request $request)
    {
        WellbeingPost::create($this->checked($request) + ['published_at' => now(), 'created_by' => Auth::id()]);

        return redirect()->route('admin.wellbeing.index')->with('success', 'Saved. ' . $this->whoSees($request));
    }

    public function edit($id)
    {
        return view('admin.wellbeing.edit', ['post' => WellbeingPost::own()->findOrFail($id), 'languages' => config('zedville.languages')]);
    }

    public function update(Request $request, $id)
    {
        WellbeingPost::own()->findOrFail($id)->update($this->checked($request));

        return redirect()->route('admin.wellbeing.index')->with('success', 'Saved. ' . $this->whoSees($request));
    }

    public function destroy($id)
    {
        WellbeingPost::own()->findOrFail($id)->delete();

        return back()->with('success', 'Deleted.');
    }

    /** What the form says, ready for the table: a video keeps no text, an article no video. */
    private function checked(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', 'in:article,video'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(Wellbeing::TOPICS))],
            'language' => ['nullable', Rule::in(array_keys(config('zedville.languages')))],
            'short_description' => ['required', 'string', 'max:400'],
            'content' => ['nullable', 'string', 'max:8000'],
            'link_url' => ['nullable', 'url', 'starts_with:https://,http://', 'max:500'],
            'youtube_url' => ['nullable', 'required_if:type,video', 'string', 'max:500', fn ($name, $value, $fail) => $request->type !== 'video' || Wellbeing::youtubeId($value) || $fail('This isn\'t the address of a YouTube video. Open the video, press Share and copy the link.')],
            'read_time' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'boolean'],
        ], [
            'short_description.required' => $request->type === 'video' ? 'Say whose video it is.' : 'Say in one or two sentences what it is about.',
            'youtube_url.required_if' => 'Paste the address of the video.',
        ]);
        $video = $data['type'] === 'video';

        return [
            'language' => $data['language'] ?? null,
            'content' => $video ? null : ($data['content'] ?? null),
            'link_url' => $video ? null : ($data['link_url'] ?? null),
            'youtube_url' => $video ? $data['youtube_url'] : null,
            'read_time' => $video ? ($data['read_time'] ?? null) : null,
            'status' => (bool) $data['status'],
        ] + $data;
    }

    private function whoSees(Request $request): string
    {
        if (!$request->boolean('status')) {
            return 'Students don\'t see it yet.';
        }
        $language = config('zedville.languages')[$request->language] ?? null;

        return $language ? "The students who use Zedville in {$language} see it first in its topic." : 'Every student sees it first in its topic.';
    }
}
