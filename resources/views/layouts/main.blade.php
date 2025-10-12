<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f8f8; margin: 0; padding: 0; }
        header { background-color: #333; color: #fff; padding: 10px; }
        header a { color: #fff; text-decoration: none; margin-right: 15px; }
        .container { padding: 20px; }
        .card { background-color: #fff; border-radius: 5px; padding: 15px; margin-bottom: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        .course { display: inline-block; background-color: #e0e0e0; padding: 5px 10px; margin: 2px; border-radius: 3px; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('students.index') }}">Daftar Mahasiswa</a>
    </header>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
