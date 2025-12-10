<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f2;
            margin: 0;
            padding: 0;
        }

        /* NAVBAR */
        .navbar {
            background: #ff4da6;
            padding: 15px 30px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(255, 0, 128, 0.3);
        }
        .navbar .title {
            font-size: 24px;
            font-weight: bold;
        }
        .navbar .menu a {
            color: white;
            font-weight: bold;
            margin-left: 20px;
            text-decoration: none;
        }
        .navbar .menu a:hover {
            text-decoration: underline;
        }

        /* CONTAINER */
        .container {
            width: 90%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(255, 0, 128, 0.2);
        }

        h2 {
            color: #ff007f;
            margin-bottom: 20px;
        }

        /* BUTTON */
        .btn {
            background: #ff4da6;
            padding: 10px 15px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }
        .btn:hover {
            background: #ff1a8c;
        }

        .btn-edit { background: #ff66c4; }
        .btn-edit:hover { background: #ff33aa; }

        .btn-delete { background: #ff3385; }
        .btn-delete:hover { background: #cc0066; }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background: #ff99cc;
            padding: 12px;
            border-radius: 10px;
        }
        td {
            background: #ffe6f7;
            padding: 10px;
            border-bottom: 3px solid white;
            border-radius: 5px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            color: #ff4da6;
            margin-top: 30px;
        }

        /* INPUT */
        input, textarea {
            padding: 10px;
            width: 100%;
            border-radius: 10px;
            margin-bottom: 15px;
            border: 1px solid #ff99cc;
        }

        /* ALERT */
        .alert {
            padding: 12px;
            background: #ffb3d9;
            border-radius: 10px;
            margin-bottom: 15px;
            font-weight: bold;
            color: #b30059;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="title">🎀 Manajemen Produk</div>
    <div class="menu">
        <a href="/dashboard">Home</a>
        <a href="/products/create">Tambah Produk</a>
        <a href="/logout">Logout</a>
    </div>
</div>

<div class="container">
    @yield('content')
</div>

<div class="footer">
    © 2025 Aplikasi Manajemen Produk — Dibuat dengan penuh cinta 💖
</div>

</body>
</html>
