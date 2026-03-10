<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Projetos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { margin-bottom: 20px; padding: 10px; background: #eee; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .alert { color: green; font-weight: bold; }
        .error { color: red; }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('projetos.index') }}">Projetos</a>
        <a href="{{ route('voluntarios.index') }}">Voluntários</a>
    </nav>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @yield('content')

</body>
</html>