<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Todolist App</title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    body {
        background:#f5f0fa;
        min-height:100vh;
        display:flex;
        flex-direction:column;
    }

    header {
        background:#8e44ad;
        color:white;
        padding:20px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }

    header h2 { font-size:20px; }
    header form button {
        background:white;
        color:#8e44ad;
        border:none;
        padding:8px 15px;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
        transition:0.3s;
    }
    header form button:hover { background:#f0e6f5; }

    main {
        flex:1;                /* pastikan main mengambil sisa tinggi */
        width:100%;            /* full width */
        max-width:1200px;      /* lebar maksimal */
        margin:20px auto;      /* center horizontal */
        padding:20px;          /* nyaman di mobile */
        min-height: calc(100vh - 80px); /* sisa tinggi body minus header */
    }

    a { color:#8e44ad; text-decoration:none; }
    a:hover { text-decoration:underline; }

    /* Tambahan untuk card container agar tidak hilang */
    .card {
        background:#fff;
        border-radius:12px;
        padding:20px;
        margin-bottom:20px;
        box-shadow:0 4px 12px rgba(0,0,0,0.05);
    }

    button {
        cursor:pointer;
    }
</style>
</head>
<body>

<header>
    <h2>TODOLIST APP</h2>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<main>
    @yield('content')
</main>

</body>
</html>
