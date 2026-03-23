<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Sistema Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="dashboard-wrapper">

    <nav class="dashboard-nav">
        <span>Olá, <strong>{{ Auth::user()->name }}</strong> 👋</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Sair</button>
        </form>
    </nav>

    <div class="dashboard-card">
        <h2>Você está logado!</h2>
        <p>qualquer aplicação de algum projeto futuro</p>
    </div>

</div>

</body>
</html>