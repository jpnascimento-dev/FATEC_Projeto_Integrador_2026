<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Fairy Teacher</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4effb;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 38px;
            background: white;
            border-radius: 22px;
            box-shadow: 0 8px 30px rgba(90, 65, 130, .10);
        }

        .login-title {
            color: #8264ad;
            font-weight: bold;
        }

        .btn-fairy {
            background: #a58acb;
            color: white;
            border: none;
            padding: 12px;
        }

        .btn-fairy:hover {
            background: #896bac;
            color: white;
        }

        .form-control {
            border-radius: 10px;
            padding: 11px;
        }

        .link-fairy {
            color: #8264ad;
        }

        .link-fairy:hover {
            color: #896bac;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="login-title">Fairy Teacher ✨</h2>
        <p class="text-muted">Bem-vinda de volta!</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">E-mail</label>

            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Seu e-mail"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Senha</label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Sua senha"
                required
            >
        </div>

        <div class="mb-3 form-check">
            <input
                type="checkbox"
                name="remember"
                class="form-check-input"
                id="remember"
            >

            <label class="form-check-label" for="remember">
                Lembrar de mim
            </label>
        </div>

        <button type="submit" class="btn btn-fairy w-100">
            Entrar
        </button>

        <div class="text-center mt-3">
            <a href="{{ route('password.request') }}"
               class="text-decoration-none link-fairy">
                Esqueci minha senha
            </a>
        </div>

        <div class="text-center mt-4">
            <p class="mb-1 text-muted">Ainda não possui uma conta?</p>

            <a href="{{ route('register') }}"
               class="text-decoration-none link-fairy fw-bold">
                Cadastre-se
            </a>
        </div>

    </form>

</div>

</body>
</html>