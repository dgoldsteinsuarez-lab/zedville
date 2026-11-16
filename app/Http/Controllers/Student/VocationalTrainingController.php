<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

/**
 * The Vocational Training Centre (Formación Profesional), a building of the
 * Education Hub (Daniel, 2026-11-15: "hay que crear un edificio para
 * Formación Profesional ... ya puedes ponerla en la ciudad"). For now it says
 * what vocational training is and what is coming: at 16, choosing a course or
 * a trade and seeing what that future could look like. Its picture
 * (public/images/vocational/scene.*) shows when there is one.
 */
class VocationalTrainingController extends Controller
{
    public function index()
    {
        return view('education.vocational.index', [
            'image' => collect(['webp', 'png', 'jpg'])->map(fn ($ext) => 'images/vocational/scene.' . $ext)
                ->first(fn ($path) => is_file(public_path($path))),
        ]);
    }
}
