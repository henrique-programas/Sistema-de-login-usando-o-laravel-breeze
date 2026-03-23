<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro — Sistema Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-card">
    <div class="auth-logo">
        <h1>Sistema<span>Login</span></h1>
    </div>

    <h2 class="auth-title">Criar conta</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}"
                   placeholder="Seu nome completo"
                   required autofocus>
            @error('name')
                <span class="input-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="seu@email.com"
                   required>
            @error('email')
                <span class="input-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password"
                   placeholder="Mínimo 8 caracteres"
                   required>
            @error('password')
                <span class="input-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmar Senha</label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Repita a senha"
                   required>
        </div>

        <button type="submit" class="btn-primary">Cadastrar</button>

        <a href="{{ route('login') }}" class="btn-secondary">
            Já tenho uma conta
        </a>
    </form>
</div>

</body>
</html>