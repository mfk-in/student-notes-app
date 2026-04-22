<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(){
        $notes = Note::latest()->get();
        return view('notes', compact('notes'));
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Note::create($validated);

        return redirect()->route('notes.index')->with('success', 'Note added successfully!');
    }
}
