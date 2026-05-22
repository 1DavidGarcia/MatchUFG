<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Match — El probador de ropa virtual con IA.')">
    <title>@yield('title', 'Match') — Match</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: { bg: '#121212', card: '#1e1e1e', border: '#2a2a2a' },
                        brand: { DEFAULT: '#6366f1', light: '#818cf8', dim: '#3730a3' },
                        accent: { DEFAULT: '#34d399', dim: '#059669' },
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #121212; color: #f1f5f9; }
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #34d399);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .glass {
            background: rgba(30,30,30,.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(99,102,241,.15);
        }
        .card-hover { transition: transform .2s, box-shadow .2s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(99,102,241,.15); }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">

    {{-- ─── HEADER DINÁMICO ───────────────────────────────────────────────────── --}}
    <header class="glass sticky top-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="text-2xl font-bold gradient-text">Match.</a>

            {{-- Navegación --}}
            <nav class="hidden md:flex items-center gap-6 text-sm text-slate-400">
                <a href="{{ route('products.index') }}" class="hover:text-white transition-colors {{ request()->routeIs('products.*') ? 'text-white font-medium' : '' }}">
                    Catálogo
                </a>
                @auth
                    <a href="{{ route('account.fittings') }}" class="hover:text-white transition-colors {{ request()->routeIs('account.fittings') ? 'text-white font-medium' : '' }}">
                        Mis Pruebas
                    </a>
                    <a href="{{ route('account.orders.index') }}" class="hover:text-white transition-colors {{ request()->routeIs('account.orders.*') ? 'text-white font-medium' : '' }}">
                        Mis Pedidos
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-white transition-colors">
                        Mis Pedidos
                    </a>
                @endauth


                {{-- Carrito con contador de artículos --}}
                @php $cartCount = array_sum(array_column(session('cart', []), 'quantity')); @endphp
                <a href="{{ route('cart.index') }}"
                   style="position:relative; text-decoration:none; color:#94a3b8;
                          display:flex; align-items:center; gap:.35rem; transition:color .2s;"
                   onmouseover="this.style.color='#f1f5f9'"
                   onmouseout="this.style.color='#94a3b8'">
                    🛒
                    @if($cartCount > 0)
                    <span style="font-size:.68rem; font-weight:700; background:#6366f1; color:#fff;
                                 padding:1px 6px; border-radius:20px; line-height:1.4;">{{ $cartCount }}</span>
                    @endif
                </a>
            </nav>

            {{-- Acciones de Usuario --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- Nombre del usuario --}}
                    <span class="hidden md:block text-sm text-slate-400">
                        Bienvenido, <span class="text-white font-medium">{{ Auth::user()->name }}</span>
                    </span>

                    {{-- Botón Panel Admin (solo para admin) --}}
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                            ⚙️ Panel Admin
                        </a>
                    @endif

                    {{-- 🔔 Campana de Notificaciones --}}
                    <div style="position:relative;" id="notif-wrapper">
                        <button id="notif-bell"
                                onclick="toggleNotifPanel()"
                                style="position:relative; width:38px; height:38px;
                                       background:rgba(99,102,241,.1); border:1px solid rgba(99,102,241,.2);
                                       border-radius:10px; cursor:pointer; display:flex;
                                       align-items:center; justify-content:center; font-size:1.1rem;
                                       transition:background .2s;"
                                onmouseover="this.style.background='rgba(99,102,241,.2)'"
                                onmouseout="this.style.background='rgba(99,102,241,.1)'">
                            🔔
                            <span id="notif-badge"
                                  style="display:none; position:absolute; top:-5px; right:-5px;
                                         width:18px; height:18px; background:#ef4444;
                                         border-radius:50%; font-size:.65rem; font-weight:700;
                                         color:#fff; align-items:center; justify-content:center;
                                         border:2px solid #121212;">
                                0
                            </span>
                        </button>

                        {{-- Panel de notificaciones --}}
                        <div id="notif-panel"
                             style="display:none; position:absolute; right:0; top:calc(100% + 10px);
                                    width:320px; background:#1e1e1e; border:1px solid #2a2a2a;
                                    border-radius:14px; box-shadow:0 20px 60px rgba(0,0,0,.5);
                                    z-index:200; overflow:hidden;">
                            <div style="padding:.85rem 1rem; border-bottom:1px solid #2a2a2a;
                                        display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:.85rem; font-weight:600; color:#f1f5f9;">Notificaciones</span>
                                <button onclick="markAllRead()"
                                        style="font-size:.75rem; color:#818cf8; background:none;
                                               border:none; cursor:pointer; padding:0;">Marcar vistas</button>
                            </div>
                            <div id="notif-list"
                                 style="max-height:340px; overflow-y:auto; padding:.5rem 0;">
                                <p id="notif-empty"
                                   style="text-align:center; color:#475569; font-size:.8rem; padding:2rem 1rem;">
                                    Sin notificaciones nuevas 🎉
                                </p>
                            </div>
                            <a href="{{ route('account.notifications') }}"
                               style="display:block; padding:.75rem; text-align:center; font-size:.78rem; 
                                      color:#818cf8; background:#1a1a1a; border-top:1px solid #2a2a2a; 
                                      text-decoration:none; font-weight:600; transition:background .2s;"
                               onmouseover="this.style.background='#252525'"
                               onmouseout="this.style.background='#1a1a1a'">
                                Ver todo el historial →
                            </a>
                        </div>

                    </div>

                    {{-- Cerrar Sesión --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="text-sm text-slate-400 hover:text-red-400 transition-colors px-3 py-2 rounded-lg border border-transparent hover:border-red-400/30">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm text-slate-400 hover:text-white transition-colors px-3 py-2">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                        Crear cuenta
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ─── MENSAJES FLASH ────────────────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto mt-4 px-6">
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl text-sm">
                ✅ {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error') || session('warning'))
        <div class="max-w-7xl mx-auto mt-4 px-6">
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl text-sm">
                ⚠️ {{ session('error') ?? session('warning') }}
            </div>
        </div>
    @endif

    {{-- ─── CONTENIDO PRINCIPAL ───────────────────────────────────────────────── --}}
    <main>
        @yield('content')
    </main>

    {{-- ─── FOOTER ────────────────────────────────────────────────────────────── --}}
    <footer class="border-t border-dark-border mt-20 py-8 px-6 text-center text-slate-600 text-sm">
        <p>© {{ date('Y') }} Match — Probador Virtual IA. Todos los derechos reservados.</p>
    </footer>

    {{-- ── Sistema de Notificaciones en Tiempo Real (Polling) ─────────────── --}}
    @auth
    <script>
    (function() {
        'use strict';

        const POLL_INTERVAL = 6000; // cada 6 segundos
        const CSRF          = document.querySelector('meta[name="csrf-token"]').content;
        let   lastCount     = 0;
        let   panelOpen     = false;

        // ── Referencia a elementos del DOM ─────────────────────────────────────
        const bell      = document.getElementById('notif-bell');
        const badge     = document.getElementById('notif-badge');
        const panel     = document.getElementById('notif-panel');
        const list      = document.getElementById('notif-list');
        const emptyMsg  = document.getElementById('notif-empty');

        // ── Abrir / cerrar panel ───────────────────────────────────────────────
        window.toggleNotifPanel = function() {
            panelOpen = !panelOpen;
            panel.style.display = panelOpen ? 'block' : 'none';
            if (panelOpen) {
                // Quitar badge al abrir
                badge.style.display = 'none';
                badge.textContent   = '0';
                lastCount = 0;
            }
        };

        // Cerrar al hacer clic fuera
        document.addEventListener('click', e => {
            if (!document.getElementById('notif-wrapper')?.contains(e.target)) {
                panel.style.display = 'none';
                panelOpen = false;
            }
        });

        // ── Marcar todo como leído ─────────────────────────────────────────────
        window.markAllRead = async function() {
            await fetch('{{ route("fitting.mark-read") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
            });
            list.innerHTML = '';
            list.appendChild(emptyMsg);
            emptyMsg.style.display = 'block';
            badge.style.display = 'none';
            lastCount = 0;
        };

        // ── Renderizar notificaciones en el panel ──────────────────────────────
        function renderNotifications(notifications) {
            if (!notifications.length) {
                list.innerHTML = '';
                list.appendChild(emptyMsg);
                emptyMsg.style.display = 'block';
                return;
            }
            emptyMsg.style.display = 'none';
            list.innerHTML = notifications.map(n => {
                const isOk    = n.status === 'completed';
                const icon    = isOk ? '✅' : '❌';
                const color   = isOk ? '#34d399' : '#f87171';
                const msg     = isOk
                    ? `Tu prueba de <strong>${n.product}</strong> está lista.`
                    : `Falló la prueba de <strong>${n.product}</strong>. <a href="/mi-cuenta/probador" style="color:#818cf8;">Reintentar →</a>`;
                return `
                    <div style="padding:.75rem 1rem; border-bottom:1px solid #2a2a2a;
                                display:flex; gap:.75rem; align-items:flex-start;">
                        <span style="font-size:1rem; flex-shrink:0; margin-top:2px;">${icon}</span>
                        <div style="flex:1; min-width:0;">
                            <p style="font-size:.8rem; color:#e2e8f0; line-height:1.4; margin:0;">${msg}</p>
                            <p style="font-size:.7rem; color:#475569; margin:.25rem 0 0;">${n.time}</p>
                        </div>
                        ${isOk && n.image ? `<a href="${n.image}" target="_blank"
                            style="flex-shrink:0; width:40px; height:40px; border-radius:6px;
                                   overflow:hidden; display:block;">
                            <img src="${n.image}" style="width:100%; height:100%; object-fit:cover;"></a>` : ''}
                    </div>`;
            }).join('');
        }

        // ── Toast emergente ───────────────────────────────────────────────────
        function showToast(notification) {
            const toast = document.createElement('div');
            const isOk  = notification.status === 'completed';
            toast.style.cssText = `
                position:fixed; bottom:1.5rem; right:1.5rem; z-index:9999;
                background:#1e1e1e; border:1px solid ${isOk ? 'rgba(52,211,153,.3)' : 'rgba(239,68,68,.3)'};
                border-radius:14px; padding:1rem 1.25rem; max-width:320px;
                box-shadow:0 20px 60px rgba(0,0,0,.5);
                display:flex; gap:.85rem; align-items:center;
                animation:slideInRight .35s ease;`;
            toast.innerHTML = `
                <span style="font-size:1.5rem; flex-shrink:0;">${isOk ? '✅' : '❌'}</span>
                <div style="flex:1;">
                    <p style="font-size:.85rem; font-weight:600; color:#f1f5f9; margin:0 0 .2rem;">
                        ${isOk ? '¡Prueba lista!' : 'Prueba fallida'}
                    </p>
                    <p style="font-size:.78rem; color:#94a3b8; margin:0;">
                        ${notification.product}
                    </p>
                </div>
                ${isOk ? `<a href="/productos/${notification.slug}" onclick="markAllRead()"
                    style="font-size:.78rem; color:#818cf8; white-space:nowrap;
                           text-decoration:none; font-weight:600;">Ver →</a>` : ''}
                <button onclick="markAllRead(); this.parentElement.remove()"


                        style="font-size:.9rem; color:#475569; background:none;
                               border:none; cursor:pointer; padding:0; margin-left:.25rem;">✕</button>`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 7000);
        }

        // ── Polling principal ─────────────────────────────────────────────────
        let isFirstPoll = true;

        async function poll() {
            try {
                const res  = await fetch('{{ route("fitting.poll") }}', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();

                const newCount = data.notifications.length;
                
                // Solo mostrar toasts si NO es la primera carga de la página
                // O si el contador aumentó respecto a la última vez en esta misma sesión de JS
                if (!isFirstPoll && newCount > lastCount) {
                    // Mostrar solo los más nuevos (los primeros del array ya que vienen por desc)
                    const diff = newCount - lastCount;
                    data.notifications.slice(0, diff).forEach(showToast);
                }
                
                lastCount = newCount;
                isFirstPoll = false;

                // Actualizar badge si el panel está cerrado
                if (newCount > 0 && !panelOpen) {
                    badge.textContent   = newCount > 9 ? '9+' : newCount;
                    badge.style.display = 'flex';
                } else if (newCount === 0) {
                    badge.style.display = 'none';
                }

                // Actualizar lista del panel
                renderNotifications(data.notifications);

            } catch (_) { /* Silencioso */ }
        }


        // Inyectar keyframe de animación del toast
        const s = document.createElement('style');
        s.textContent = `@keyframes slideInRight {
            from { transform: translateX(120%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }`;
        document.head.appendChild(s);

        // Primera consulta inmediata + polling periódico
        poll();
        setInterval(poll, POLL_INTERVAL);
    })();
    </script>
    @endauth

    <script src="{{ asset('js/defer-loader.js') }}"></script>
    @stack('scripts')
</body>
</html>
