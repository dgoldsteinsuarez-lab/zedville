<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomPoster;
use App\Models\SchoolDomain;
use App\Services\PosterWall;
use App\Support\Posters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

/**
 * Admin > City and shops > Poster room: Zedville's own posters (App\Support\Posters), which change by themselves every
 * month (App\Services\PosterWall) and can be taken down one by one, and the pictures an admin hangs there.
 */
class RoomPosterController extends Controller
{
    public function poster(Request $request, PosterWall $wall)
    {
        $languages = config('zedville.languages');
        $language = isset($languages[$request->query('lang')]) ? $request->query('lang') : 'en';
        $month = $wall->month();

        return view('admin.education.poster.index', [
            'posters' => RoomPoster::uploaded()->latest('id')->get(),
            'schools' => SchoolDomain::orderBy('school_name')->pluck('school_name', 'id'),
            'languages' => $languages,
            'language' => $language,
            'catalogue' => collect(Posters::keys())->mapWithKeys(fn ($key) => [$key => Posters::get($key, $language)]),
            'off' => RoomPoster::off(),
            'now' => array_filter($wall->keys($month)),
            'new' => $wall->arrivals($month),
            'coming' => $wall->arrivals($month + 1),
            'going' => $wall->departures($month),
            'calendar' => $wall->calendar(),
        ]);
    }

    /** Takes down or hangs again one of Zedville's posters (key) or an uploaded picture (id). */
    public function switchPoster(Request $request)
    {
        $data = $request->validate([
            'key' => ['required_without:id', 'nullable', Rule::in(Posters::keys())],
            'id' => ['required_without:key', 'nullable', Rule::exists('room_poster', 'id')->whereNull('poster_key')],
            'on' => ['required', 'boolean'],
        ]);
        $on = (bool) $data['on'];

        if (!empty($data['key'])) {
            RoomPoster::updateOrCreate(
                ['poster_key' => $data['key']],
                ['active' => $on, 'user_id' => Auth::id(), 'poster_name' => Posters::get($data['key'], 'en')['by']]
            );
        } else {
            RoomPoster::findOrFail($data['id'])->update(['active' => $on]);
        }

        return back()->withFragment(!empty($data['key']) ? 'all' : '')->with('success', $on ? 'The poster hangs again.' : 'The poster is taken down. You can hang it again whenever you want.');
    }

    public function storePoster(Request $request)
    {
        $data = $request->validate([
            'poster_name' => 'required|string|max:255',
            'poster_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'sid' => ['nullable', Rule::exists('school_domains', 'id')],
        ]);

        RoomPoster::create([
            'user_id' => Auth::id(),
            'sid' => $data['sid'] ?? null,
            'poster_name' => $data['poster_name'],
            'poster_image' => $this->keep($request->file('poster_image')),
        ]);

        return back()->with('success', 'The picture hangs in the poster room.');
    }

    public function updatePoster(Request $request, $id)
    {
        $data = $request->validate([
            'poster_name' => 'required|string|max:255',
            'poster_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'sid' => ['nullable', Rule::exists('school_domains', 'id')],
        ]);
        $poster = RoomPoster::uploaded()->findOrFail($id);

        $poster->poster_name = $data['poster_name'];
        if ($request->has('sid')) {
            $poster->sid = $data['sid'] ?? null;
        }
        if ($request->hasFile('poster_image')) {
            $old = $poster->poster_image;
            $poster->poster_image = $this->keep($request->file('poster_image'));
            $this->forget($old);
        }
        $poster->save();

        return back()->with('success', 'Poster updated successfully');
    }

    public function deletePoster(Request $request, $id)
    {
        if ($request->confirm_code != $request->delete_code) {
            return back()->with('error', 'Confirmation code does not match.');
        }
        $poster = RoomPoster::uploaded()->find($id);

        if (!$poster) {
            return back()->with('error', 'Poster not found');
        }

        $this->forget($poster->poster_image);
        $poster->delete();

        return back()->with('success', 'Poster deleted successfully');
    }

    /** Puts an uploaded picture in its folder; returns its name there. */
    private function keep($file): string
    {
        $name = time() . '_' . uniqid() . '.' . $file->guessExtension();
        $file->move(public_path('uploads/room_poster'), $name);

        return $name;
    }

    private function forget(?string $name): void
    {
        if ($name) {
            File::delete(public_path('uploads/room_poster/' . basename($name)));
        }
    }
}
