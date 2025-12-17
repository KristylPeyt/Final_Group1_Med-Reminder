<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NotesController extends Controller
{
    public function index()
    {
        // Return all notes of logged-in user
        return response()->json(Note::where('user_id', auth()->id())->orderBy('created_at','desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate(['text' => 'required|string|max:255']);

        $note = Note::create([
            'user_id' => auth()->id(),
            'text' => $request->text
        ]);

        return response()->json($note);
    }

    public function destroy($id)
    {
        $note = Note::where('user_id', auth()->id())->findOrFail($id);
        $note->delete();
        return response()->json(['success' => true]);
    }
}


