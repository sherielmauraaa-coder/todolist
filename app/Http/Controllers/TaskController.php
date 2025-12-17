<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Todolist;

class TaskController extends Controller
{
    public function store(Request $request, Todolist $todolist)
    {
        $request->validate([
            'title' => 'required'
        ]);

        // keamanan: pastikan todolist milik user
        abort_if($todolist->user_id !== auth()->id(), 403);

        $todolist->tasks()->create([
            'title' => $request->title,
            'is_done' => false
        ]);

        return back();
    }

    public function edit(Task $task)
    {
        // keamanan: task → todolist → user
        abort_if($task->todolist->user_id !== auth()->id(), 403);

        return view('task.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->todolist->user_id !== auth()->id(), 403);

        $request->validate([
            'title' => 'required'
        ]);

        $task->update([
            'title' => $request->title
        ]);

        return redirect('/todolists/' . $task->todolist_id);
    }

    public function destroy(Task $task)
    {
        abort_if($task->todolist->user_id !== auth()->id(), 403);

        $task->delete();

        return back();
    }

    public function toggle(Task $task)
    {
        abort_if($task->todolist->user_id !== auth()->id(), 403);

        $task->update([
            'is_done' => ! $task->is_done
        ]);

        return back();
    }
}
