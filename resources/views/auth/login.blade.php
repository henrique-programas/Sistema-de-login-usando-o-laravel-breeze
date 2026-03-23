<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistema Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-card">
    <div class="auth-logo">
        <h1>Sistema<span>Login</span></h1>
    </div>

    <h2 class="auth-title">Entrar na conta</h2>

    {{-- Mensagem de sessão (ex: após redefinir senha) --}}
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    {{-- Erros gerais --}}
    @if ($errors->any())
        <div class="alert-error">Verifique os campos abaixo.</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="seu@email.com"
                   required autofocus>
            @error('email')
                <span class="input-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password"
                   placeholder="••••••••"
                   required>
            @error('password')
                <span class="input-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="remember-row">
            <label>
                <input type="checkbox" name="remember">
                Lembrar de mim
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Esqueceu a senha?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary">Entrar</button>

        <a href="{{ route('register') }}" class="btn-secondary">
            Criar nova conta
        </a>
    </form>
</div>

</body>
</html>