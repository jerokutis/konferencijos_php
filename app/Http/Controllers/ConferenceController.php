<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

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

    public function create(): View
    {
        return view('conferences.create', [
            'conference' => new Conference,
        ]);
    }

    public function store(ConferenceRequest $request): RedirectResponse
    {
        Conference::create($request->validated());

        return to_route('conferences.index');
    }

    public function edit(Conference $conference): View
    {
        return view('conferences.edit', compact('conference'));
    }

    public function update(Conference $conference, ConferenceRequest $request): RedirectResponse
    {
        $conference->update($request->validated());

        return to_route('conferences.index');
    }

    public function destroy(Conference $conference): RedirectResponse
    {
        $conference->delete();

        return to_route('conferences.index');
    }
}
