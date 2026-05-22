<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Crea tu cuenta en Match y pruébate ropa virtualmente con IA.">
    <title>Crear Cuenta — Match</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:       #0f0f13;
            --surface:  #1a1a24;
            --border:   #2a2a3a;
            --accent:   #7c6af7;
            --accent-2: #f06292;
            --text:     #e8e8f0;
            --muted:    #8888aa;
            --error:    #f87171;
            --success:  #4ade80;
            --radius:   14px;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-image: radial-gradient(ellipse at 80% 50%, rgba(124,106,247,.12) 0%, transparent 60%),
                              radial-gradient(ellipse at 20% 20%, rgba(240,98,146,.08) 0%, transparent 50%);
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2.5rem;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 25px 60px rgba(0,0,0,.4);
        }
        .logo {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: .5rem;
        }
        .subtitle { text-align: center; color: var(--muted); font-size: .9rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.1rem; }
        label { display: block; font-size: .85rem; font-weight: 500; margin-bottom: .4rem; color: var(--muted); }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .95rem;
            font-family: inherit;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(124,106,247,.15); }
        input.is-error { border-color: var(--error); }
        .error-msg { color: var(--error); font-size: .8rem; margin-top: .35rem; }
        .alert-error {
            background: rgba(248,113,113,.1);
            border: 1px solid rgba(248,113,113,.3);
            border-radius: 10px;
            padding: .85rem 1rem;
            color: var(--error);
            font-size: .9rem;
            margin-bottom: 1.5rem;
        }
        /* Indicador de fortaleza de contraseña */
        .password-hint {
            font-size: .75rem;
            color: var(--muted);
            margin-top: .35rem;
        }
        .btn-submit {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: .5rem;
            transition: opacity .2s, transform .15s;
        }
        .btn-submit:hover { opacity: .9; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }
        .terms {
            font-size: .78rem;
            color: var(--muted);
            text-align: center;
            margin-top: 1rem;
        }
        .divider { text-align: center; color: var(--muted); font-size: .85rem; margin: 1.5rem 0; position: relative; }
        .divider::before, .divider::after {
            content: ''; position: absolute; top: 50%;
            width: 38%; height: 1px; background: var(--border);
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }
        .link-login {
            display: block; text-align: center;
            color: var(--accent); text-decoration: none; font-size: .9rem; font-weight: 500;
        }
        .link-login:hover { color: var(--accent-2); }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">Match.</div>
    <p class="subtitle">Crea tu cuenta y empieza a probarte ropa con IA</p>

    {{-- ─── Error general del servicio (RuntimeException) ─────────────────── --}}
    @error('general')
        <div class="alert-error" role="alert">⚠ {{ $message }}</div>
    @enderror

    {{-- ─── Formulario de Registro ──────────────────────────────────────────── --}}
    <form method="POST" action="{{ route('register.submit') }}" id="register-form">
        @csrf

        {{-- Nombre --}}
        <div class="form-group">
            <label for="name">Nombre completo</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Ana García"
                autocomplete="name"
                required
                class="{{ $errors->has('name') ? 'is-error' : '' }}"
            >
            @error('name')
                <p class="error-msg">⚠ {{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="tu@email.com"
                autocomplete="email"
                required
                class="{{ $errors->has('email') ? 'is-error' : '' }}"
            >
            @error('email')
                <p class="error-msg">⚠ {{ $message }}</p>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Mínimo 8 caracteres"
                autocomplete="new-password"
                required
                class="{{ $errors->has('password') ? 'is-error' : '' }}"
            >
            @error('password')
                <p class="error-msg">⚠ {{ $message }}</p>
            @else
                <p class="password-hint">Al menos 8 caracteres, con mayúsculas, minúsculas y números.</p>
            @enderror
        </div>

        {{-- Confirmar Contraseña --}}
        <div class="form-group">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Repite tu contraseña"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn-submit" id="btn-register">Crear mi cuenta</button>

        <p class="terms">Al registrarte, aceptas los Términos de Uso y la Política de Privacidad.</p>
    </form>

    <div class="divider">¿Ya tienes cuenta?</div>
    <a href="{{ route('login') }}" class="link-login" id="link-to-login">Iniciar sesión</a>
</div>
</body>
</html>
