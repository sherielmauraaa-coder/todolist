<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <style>
        /* Reset & font */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f0fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #8e44ad; /* lilac */
        }

        .alert-error {
            background-color: #f5b7b1;
            color: #641e16;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        form input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #dcd3e1;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }

        form input:focus {
            border-color: #8e44ad;
            outline: none;
        }

        label {
            display: flex;
            align-items: center;
            font-size: 14px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        input[type="checkbox"] {
            margin-right: 10px;
            width: 18px;
            height: 18px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #8e44ad;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #732d91;
        }

        .bottom-link {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .bottom-link a {
            color: #8e44ad;
            text-decoration: none;
            font-weight: bold;
        }

        .bottom-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Task</h2>

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/tasks/{{ $task->id }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $task->title }}" placeholder="Judul Task" required>
        <label>
            <input type="checkbox" name="is_done" {{ $task->is_done ? 'checked' : '' }}> Done
        </label>
        <button type="submit">Update</button>
    </form>

    <div class="bottom-link">
        <a href="/todolists/{{ $task->todolist_id }}">Kembali ke list</a>
    </div>
</div>

</body>
</html>
