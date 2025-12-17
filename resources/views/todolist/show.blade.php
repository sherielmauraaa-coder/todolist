@extends('layout')

@section('content')
<div style="max-width: 1000px; margin: 40px auto;">

    <h3 style="color:#8e44ad; margin-bottom:20px; text-align:center;">{{ $todolist->title }}</h3>

    {{-- Form tambah task --}}
    <form method="POST" action="/todolists/{{ $todolist->id }}/tasks" style="display:flex; margin-bottom:20px;">
        @csrf
        <input name="title" placeholder="Task baru" style="flex:1; padding:10px; border:1px solid #dcd3e1; border-radius:8px 0 0 8px; font-size:16px;">
        <button type="submit" style="background:#8e44ad; color:white; border:none; padding:10px 15px; border-radius:0 8px 8px 0; cursor:pointer;">Tambah</button>
    </form>

    {{-- List tasks --}}
    <ul style="list-style:none; padding:0;">
        @foreach($todolist->tasks as $task)
        <li style="background:#fff; padding:12px 15px; border-radius:10px; margin-bottom:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05); display:flex; align-items:center; justify-content:space-between;">
            
            <div style="display:flex; align-items:center; gap:10px;">
                {{-- Toggle is_done --}}
                <form method="POST" action="/tasks/{{ $task->id }}/toggle" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <button type="submit" style="border:none; background:none; font-size:18px; cursor:pointer;">
                        {{ $task->is_done ? '✔' : '○' }}
                    </button>
                </form>

                <span style="text-decoration: {{ $task->is_done ? 'line-through' : 'none' }}; color: {{ $task->is_done ? '#7d6b7d' : '#4a235a' }};">
                    {{ $task->title }}
                </span>
            </div>

            <div style="display:flex; gap:8px;">
                <a href="/tasks/{{ $task->id }}/edit" style="color:#8e44ad; text-decoration:none;">Edit</a>

                <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#f1948a; color:white; border:none; padding:4px 8px; border-radius:6px; cursor:pointer;">Hapus</button>
                </form>
            </div>
        </li>
        @endforeach
    </ul>

    {{-- Kembali --}}
    <div style="margin-top:20px; text-align:center;">
        <a href="/todolists" style="color:#8e44ad; text-decoration:none; font-weight:bold;">← Kembali</a>
    </div>

</div>
@endsection
