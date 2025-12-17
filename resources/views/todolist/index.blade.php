@extends('layout')

@section('content')
<div style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
    <div style="text-align:right; margin-bottom:20px;">
        <a href="/todolists/create" style="background:#8e44ad; color:white; padding:10px 15px; border-radius:8px; text-decoration:none;">+ List Baru</a>
    </div>

    <ul style="list-style:none; padding:0;">
        @foreach($todolists as $list)
        <li style="background:#fff; padding:15px 20px; border-radius:10px; margin-bottom:15px; box-shadow:0 4px 10px rgba(0,0,0,0.05); display:flex; justify-content:space-between; align-items:center;">
            <span style="font-weight:600; color:#4a235a;">{{ $list->title }}</span>
            <div>
                <a href="/todolists/{{ $list->id }}" style="margin-right:10px; color:#8e44ad; text-decoration:none;">Detail</a>
                <a href="/todolists/{{ $list->id }}/edit" style="margin-right:10px; color:#8e44ad; text-decoration:none;">Edit</a>

                <form method="POST" action="/todolists/{{ $list->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#f1948a; color:white; border:none; padding:5px 10px; border-radius:6px; cursor:pointer;">Hapus</button>
                </form>
            </div>
        </li>
        @endforeach
    </ul>

    @if($todolists->isEmpty())
        <p style="text-align:center; color:#8e44ad; margin-top:20px;">Belum ada list todolist</p>
    @endif
</div>
@endsection
