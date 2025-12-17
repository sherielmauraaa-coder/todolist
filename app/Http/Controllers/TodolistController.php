<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todolist;

class TodolistController extends Controller
{
    public function index()
{
    $todolists = auth()->user()->todolists ?? collect(); // default collection kosong
    return view('todolist.index', compact('todolists'));
}


    public function create()
    {
        return view('todolist.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        auth()->user()->todolists()->create([
            'title' => $request->title
        ]);

        return redirect('/todolists');
    }

    public function show(Todolist $todolist)
    {
        $this->authorizeOwner($todolist);

        // eager load tasks biar aman
        $todolist->load('tasks');

        return view('todolist.show', compact('todolist'));
    }

    public function edit(Todolist $todolist)
    {
        $this->authorizeOwner($todolist);

        return view('todolist.edit', compact('todolist'));
    }

    public function update(Request $request, Todolist $todolist)
    {
        $this->authorizeOwner($todolist);

        $request->validate([
            'title' => 'required'
        ]);

        $todolist->update([
            'title' => $request->title
        ]);

        return redirect('/todolists');
    }

    public function destroy(Todolist $todolist)
    {
        $this->authorizeOwner($todolist);

        $todolist->delete();

        return redirect('/todolists');
    }

    private function authorizeOwner(Todolist $todolist)
    {
        abort_if($todolist->user_id !== auth()->id(), 403, 'Unauthorized');
    }
}
