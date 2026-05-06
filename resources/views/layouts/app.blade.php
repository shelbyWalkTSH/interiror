<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Планировки</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F5F1EA;
            color: #3E3E3E;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: #fff;
            padding: 15px 0;
        }

        .card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            transition: 0.3s;
        }

        .card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<nav class="navbar shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Лого -->
        <a href="/" class="text-decoration-none text-dark">
            <h4 class="mb-0">Планировки</h4>
        </a>

        <div class="d-flex align-items-center gap-2">

            @auth

                @if(auth()->user()->role === 'admin')
                    <a href="/admin" class="btn btn-sm btn-dark">Админка</a>
                @endif

                <a href="/cart" class="btn btn-sm btn-outline-dark">
                    Сохранённое
                </a>

                <span>{{ auth()->user()->name }}</span>

                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn btn-sm btn-outline-dark">Выйти</button>
                </form>

            @else
                <a href="/login" class="btn btn-sm btn-outline-dark">Вход</a>
                <a href="/register" class="btn btn-sm btn-dark">Регистрация</a>
            @endauth

        </div>

    </div>
</nav>

@yield('content')

</body>
</html>