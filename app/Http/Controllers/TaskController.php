<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // INDEX – tampilkan semua task
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();

        return view('tasks.index', compact('tasks'));
    }

    // STORE – simpan task baru
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Task::create([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => 'pending',
        ]);

        return redirect()->back()->with('success', 'Task Added Successfully');
    }

    // EDIT – tampilkan form edit
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    // UPDATE – update data task
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,completed',
        ]);

        $task = Task::findOrFail($id);

        $task->update([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return redirect('/')->with('success', 'Task Edited Successfully');
    }

    // DELETE – hapus task
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back()->with('success', 'Task Deleted Successfully');
    }
}
