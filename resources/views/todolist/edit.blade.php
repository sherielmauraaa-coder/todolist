@extends('layout')

@section('content')
<div style="max-width: 600px; margin:40px auto; padding:20px; background:#fff; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05);">
    <h3 style="color:#8e44ad; margin-bottom:20px;">Edit Todolist</h3>

    <form method="POST" action="/todolists/{{ $todolist->id }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $todolist->title }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #dcd3e1; margin-bottom:15px;" required>
        <button type="submit" style="background:#8e44ad; color:white; padding:10px 15px; border:none; border-radius:8px; cursor:pointer;">Simpan</button>
    </form>

    <div style="margin-top:15px;">
        <a href="/todolists" style="color:#8e44ad;">← Kembali ke list</a>
    </div>
</div>
@endsection
