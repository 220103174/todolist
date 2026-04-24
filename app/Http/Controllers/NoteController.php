<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Tampilkan daftar catatan dengan filter kategori.
     */
    public function index(Request $request)
    {
        $query = Note::where('user_id', auth()->id());

        // Filter kategori (all, work, school, personal, idea)
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        $notes = $query->latest()->get();
        
        return view('notes.index', [
            'notes' => $notes,
            'total' => $notes->count()
        ]);
    }

    public function create()
    {
        return view('notes.create'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category' => 'required|in:work,school,personal,idea', 
        ]);

        Note::create([
            'user_id' => auth()->id(),
            'title'   => $request->title,
            'content' => $request->content,
            'category'=> $request->category, // Mengambil langsung dari input radio yang dipilih
            'color'   => 'c-blue', // Bisa diabaikan karena kita pakai sistem warna kategori di CSS
        ]);

        return redirect()->route('notes.index')->with('success', 'Catatan berhasil disimpan ✨');
    }

    public function edit(Note $note)
    {
        if ($note->user_id !== auth()->id()) { abort(403); }
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        if ($note->user_id !== auth()->id()) { abort(403); }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category' => 'required|in:work,school,personal,idea',
        ]);

        $note->update([
            'title'   => $request->title,
            'content' => $request->content,
            'category'=> $request->category,
        ]);

        return redirect()->route('notes.index')->with('success', 'Catatan berhasil diperbarui ✨');
    }

    public function show(Note $note)
    {
        if ($note->user_id !== auth()->id()) { abort(403); }
        return view('notes.show', compact('note'));
    }

    public function destroy(Note $note)
    {
        if ($note->user_id !== auth()->id()) { abort(403); }
        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Catatan berhasil dihapus.');
    }
}