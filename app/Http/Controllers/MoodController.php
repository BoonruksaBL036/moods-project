<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moods = Auth::user()->moods()->orderBy('date', 'desc')->paginate(10);
        return view('moods.index', compact('moods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('moods.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required|string|in:happy,sad,neutral,excited,calm',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        Auth::user()->moods()->create([
            'mood' => $request->mood,
            'date' => $request->date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('moods.index')->with('success', 'Mood logged successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mood $mood)
    {
        // Not typically needed for this kind of app, redirect to index
        return redirect()->route('moods.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mood $mood)
    {
        // Authorization: Ensure the mood belongs to the authenticated user
        if ($mood->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('moods.edit', compact('mood'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mood $mood)
    {
        // Authorization: Ensure the mood belongs to the authenticated user
        if ($mood->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'mood' => 'required|string|in:happy,sad,neutral,excited,calm',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $mood->update([
            'mood' => $request->mood,
            'date' => $request->date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('moods.index')->with('success', 'Mood updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mood $mood)
    {
        // Authorization: Ensure the mood belongs to the authenticated user
        if ($mood->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $mood->delete();

        return redirect()->route('moods.index')->with('success', 'Mood deleted successfully.');
    }
}
