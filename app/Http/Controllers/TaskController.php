<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->category && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->date) {
            $query->whereDate('due_date', $request->date);
        }

        if ($request->filter === 'done') {
            $query->where('status', 'completed');
        } elseif ($request->filter === 'active') {
            $query->where('status', '!=', 'completed');
        }

        $tasks   = $query->latest()->get();
        $total   = Task::count();
        $selesai = Task::where('status', 'completed')->count();
        $belum   = $total - $selesai;

        return view('tasks.index', compact('tasks', 'total', 'selesai', 'belum'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required|in:work,school,personal,idea', 
            'deadline' => 'nullable|date',
            'status'   => 'required|in:pending,in_progress,completed'
        ]);

        Task::create([
            'title'    => $request->title,
            'category' => $request->category,
            'due_date' => $request->deadline, 
            'status'   => $request->status,
        ]);

        return redirect('/tasks')->with('success', 'Tugas berhasil disimpan!');
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required|in:work,school,personal,idea',
            'deadline' => 'nullable|date',
            'status'   => 'required|in:pending,in_progress,completed'
        ]);

        $task = Task::findOrFail($id);
        $task->update([
            'title'    => $request->title,
            'category' => $request->category,
            'due_date' => $request->deadline,
            'status'   => $request->status,
        ]);

        return redirect('/tasks')->with('success', 'Tugas diperbarui!');
    }

    public function toggle(Task $task)
    {
        $task->update([
            'status' => $task->status === 'completed' ? 'pending' : 'completed',
        ]);
        return back();
    }

    public function destroy($id)
    {
        Task::destroy($id);
        return redirect('/tasks')->with('success', 'Tugas dihapus.');
    }
}