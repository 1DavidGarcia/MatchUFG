<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inicia sesión en Match — El probador de ropa virtual con IA.">
    <title>Iniciar Sesión — Match</title>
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
            background-image: radial-gradient(ellipse at 20% 50%, rgba(124,106,247,.12) 0%, transparent 60%),
                              radial-gradient(ellipse at 80% 20%, rgba(240,98,146,.08) 0%, transparent 50%);
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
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
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-size: .85rem; font-weight: 500; margin-bottom: .4rem; color: var(--muted); }
        input[type="email"],
        input[type="password"],
        input[type="text"] {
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
        .error-msg { color: var(--error); font-size: .8rem; margin-top: .35rem; display: flex; align-items: center; gap: .3rem; }
        .alert-error {
            background: rgba(248,113,113,.1);
            border: 1px solid rgba(248,113,113,.3);
            border-radius: 10px;
            padding: .85rem 1rem;
            color: var(--error);
            font-size: .9rem;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: rgba(74,222,128,.1);
            border: 1px solid rgba(74,222,128,.3);
            border-radius: 10px;
            padding: .85rem 1rem;
            color: var(--success);
            font-size: .9rem;
            margin-bottom: 1.5rem;
        }
        .remember-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        .remember-row label { margin: 0; display: flex; align-items: center; gap: .5rem; color: var(--text); cursor: pointer; }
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
            transition: opacity .2s, transform .15s;
        }
        .btn-submit:hover { opacity: .9; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }
        .divider { text-align: center; color: var(--muted); font-size: .85rem; margin: 1.5rem 0; position: relative; }
        .divider::before, .divider::after {
            content: ''; position: absolute; top: 50%;
            width: 40%; height: 1px; background: var(--border);
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }
        .link-register {
            display: block; text-align: center;
            color: var(--accent); text-decoration: none; font-size: .9rem; font-weight: 500;
            transition: color .2s;
        }
        .link-register:hover { color: var(--accent-2); }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">Match.</div>
    <p class="subtitle">Inicia sesión para acceder al probador virtual IA</p>

    {{-- ─── Mensajes de sesión ──────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="alert-success" role="alert">{{ session('success') }}</div>
    @endif

    {{-- ─── Error de credenciales (AuthenticationException) ─────────────── --}}
    @error('email')
        <div class="alert-error" role="alert">⚠ {{ $message }}</div>
    @enderror

    {{-- ─── Formulario de Login ─────────────────────────────────────────── --}}
    <form method="POST" action="{{ route('login.submit') }}" id="login-form">
        @csrf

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
        </div>

        {{-- Contraseña --}}
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
                required
                class="{{ $errors->has('password') ? 'is-error' : '' }}"
            >
            @error('password')
                <p class="error-msg">⚠ {{ $message }}</p>
            @enderror
        </div>

        {{-- Recuérdame --}}
        <div class="remember-row">
            <label for="remember">
                <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Recordarme
            </label>
        </div>

        <button type="submit" class="btn-submit" id="btn-login">Iniciar sesión</button>
    </form>

    <div class="divider">¿No tienes cuenta?</div>
    <a href="{{ route('register') }}" class="link-register" id="link-to-register">Crear cuenta gratis</a>
</div>
</body>
</html>
