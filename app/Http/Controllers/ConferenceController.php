<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Contracts\View\View;

class ConferenceController extends Controller
{
    public function index(): View
    {
        $conferences = Conference::orderBy('conference_date')->get();

        return view('conferences.index', compact('conferences'));
    }

    public function show(Conference $conference): View
    {
        return view('conferences.show', compact('conference'));
    }
}
