<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\Dominoes;
use App\Support\Hybrid;
use App\Support\PlacePicture;

/**
 * Holistonomy: the economy's domino effect (Daniel, 2026-12-23: "Can you put a
 * globe in the city map? and add this activity there? We could make a
 * combinated name between economy and holistic, like holistonomy?"). The
 * student chooses a product, sees what happens to it and guesses, one domino
 * at a time, what falls next. For every level; nothing is saved on the server.
 */
class HolistonomyController extends Controller
{
    public function index()
    {
        return view('education.holistonomy.index', [
            'chains' => Dominoes::all(! Hybrid::on()),
            'groups' => Dominoes::groups(),
            'image' => PlacePicture::url('holistonomy'),
            'globe' => PlacePicture::url('holistonomy', 'globe'),
        ]);
    }
}
