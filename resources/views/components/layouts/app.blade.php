<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Training Institute' }} | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #ffffff;
            color: #111827;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: #16283b;
            color: #ffffff;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand {
            color: #ffffff;
            text-decoration: none;
            font-size: 20px;
            font-weight: 700;
        }
        nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        nav a {
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
        }
        nav a:hover { text-decoration: underline; }
        .btn-logout {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        main {
            flex: 1;
            width: 100%;
            max-width: 1100px;
            margin: 28px auto;
            padding: 0 24px;
        }
        h1 { font-size: 32px; margin-bottom: 18px; }
        .alert-success {
            background-color: #e6f4ea;
            color: #1e4620;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-secondary {
            background-color: transparent;
            color: #2563eb;
            padding: 8px 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 10px 14px;
            text-align: left;
        }
        th { background-color: #f9fafb; font-weight: 700; }
        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: 500; }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            max-width: 460px;
            padding: 8px 10px;
            border: 1px solid #9ca3af;
            border-radius: 4px;
            font-size: 14px;
        }
        footer {
            background-color: #f3f4f6;
            color: #4b5563;
            text-align: center;
            padding: 14px;
            font-size: 13px;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="brand">Training Institute</a>
        <nav>
            @auth
                <a href="{{ route('courses.index') }}">Courses</a>
                <a href="{{ route('students.index') }}">Students</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Log Out</button>
                </form>
            @else
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
    </header>

    <main>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        {{ $slot }}
    </main>

    <footer>
        &copy; {{ date('Y') }} Training Institute Management System
    </footer>
</body>
</html>