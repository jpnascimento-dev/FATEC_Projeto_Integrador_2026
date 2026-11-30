
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Fairy Teacher</title>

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

        .register-card {
            width: 100%;
            max-width: 450px;
            padding: 38px;
            background: white;
            border-radius: 22px;
            box-shadow: 0 8px 30px rgba(90, 65, 130, .10);
        }

        .register-title {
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
    </style>
</head>

<body>

<div class="register-card">

    <div class="text-center mb-4">
        <h2 class="register-title">Fairy Teacher ✨</h2>
        <p class="text-muted">Crie sua conta!</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nome completo</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                placeholder="Digite seu nome"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Digite seu e-mail"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Telefone</label>
            <input
                type="text"
                name="telefone"
                class="form-control"
                value="{{ old('telefone') }}"
                placeholder="Digite seu telefone"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Crie uma senha"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Confirmar senha</label>
            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Digite a senha novamente"
                required
            >
        </div>

        <button type="submit" class="btn btn-fairy w-100">
            Criar conta
        </button>

        <div class="text-center mt-3">
            Já possui uma conta?
            <a href="{{ route('login') }}" class="text-decoration-none">
                Fazer login
            </a>
        </div>

    </form>

</div>

</body>
</html>
