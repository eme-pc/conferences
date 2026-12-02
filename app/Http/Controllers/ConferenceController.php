<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferenceController extends Controller
{
    public function index(): View
    {
        return view('conferences.index', [
            'conferences' => Conference::orderBy('conference_date')->orderBy('id')->get(),
        ]);
    }

    public function show(Conference $conference): View
    {
        return view('conferences.show', compact('conference'));
    }

    public function create(): View
    {
        return view('conferences.create', ['conference' => new Conference]);
    }

    public function store(ConferenceRequest $request): RedirectResponse
    {
        $conference = Conference::create($request->validated());

        return to_route('conferences.show', $conference)->with('status', __('app.created'));
    }

    public function edit(Conference $conference): View
    {
        return view('conferences.edit', compact('conference'));
    }

    public function update(ConferenceRequest $request, Conference $conference): RedirectResponse
    {
        $conference->update($request->validated());

        return to_route('conferences.show', $conference)->with('status', __('app.updated'));
    }

    public function destroy(Conference $conference): RedirectResponse
    {
        $conference->delete();

        return to_route('conferences.index')->with('status', __('app.deleted'));
    }
}
