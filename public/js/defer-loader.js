/**
 * defer-loader.js — Motor Global de Carga Diferida (AJAX)
 *
 * Patrón: Skeleton → fetch() → reemplazar contenido
 *
 * Uso en vistas Blade:
 *   <div id="data-container"
 *        data-defer-load="true"
 *        data-url="{{ route('products.index') }}">
 *     <!-- Skeleton HTML aquí -->
 *   </div>
 *
 * El servidor detecta la petición AJAX con $request->ajax()
 * y devuelve solo el HTML del partial, no la página completa.
 */

'use strict';

const DeferLoader = (() => {

    // ─── Spinner / Overlay ────────────────────────────────────────────────────
    const OVERLAY_HTML = `
        <div class="defer-overlay" style="
            position:absolute; inset:0; z-index:10;
            background:rgba(18,18,18,.75);
            backdrop-filter:blur(4px);
            display:flex; align-items:center; justify-content:center;
            border-radius:inherit;">
            <div style="display:flex; flex-direction:column; align-items:center; gap:12px;">
                <div style="
                    width:40px; height:40px;
                    border:3px solid rgba(99,102,241,.2);
                    border-top-color:#6366f1;
                    border-radius:50%;
                    animation:spin .75s linear infinite;">
                </div>
                <span style="font-size:13px; color:#94a3b8;">Cargando...</span>
            </div>
        </div>`;

    const ERROR_HTML = (msg = 'Error al cargar los datos.') => `
        <div style="
            padding:3rem; text-align:center; color:#f87171;
            background:rgba(248,113,113,.05);
            border:1px solid rgba(248,113,113,.2);
            border-radius:12px; margin:1rem;">
            <div style="font-size:2rem; margin-bottom:.75rem;">⚠️</div>
            <p style="font-weight:600;">${msg}</p>
            <button onclick="location.reload()"
                    style="margin-top:1rem; padding:.5rem 1.2rem;
                           background:#6366f1; color:#fff; border:none;
                           border-radius:8px; cursor:pointer; font-size:13px;">
                Reintentar
            </button>
        </div>`;

    // ─── CSS de animación (inyectado una sola vez) ────────────────────────────
    function injectStyles() {
        if (document.getElementById('defer-loader-styles')) return;
        const style = document.createElement('style');
        style.id = 'defer-loader-styles';
        style.textContent = `
            @keyframes spin { to { transform: rotate(360deg); } }
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: .4; }
            }
            .defer-skeleton {
                animation: pulse 1.5s ease-in-out infinite;
                background: linear-gradient(90deg, #1e1e1e 25%, #2a2a2a 50%, #1e1e1e 75%);
                background-size: 200% 100%;
                border-radius: 8px;
            }
            [data-defer-load] { position: relative; min-height: 120px; }
        `;
        document.head.appendChild(style);
    }

    // ─── fetch() con headers AJAX ─────────────────────────────────────────────
    async function fetchPartial(url) {
        const res = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute('content') ?? '',
            },
        });

        if (!res.ok) {
            throw new Error(`HTTP ${res.status}: ${res.statusText}`);
        }

        return res.text();
    }

    // ─── Carga inicial de un contenedor ──────────────────────────────────────
    async function loadContainer(container) {
        const url = container.dataset.url;
        if (!url) return;

        // Guardar skeleton original para restaurarlo en error
        const originalContent = container.innerHTML;

        // Mostrar overlay sobre el skeleton
        const overlay = document.createElement('div');
        overlay.innerHTML = OVERLAY_HTML;
        container.style.position = 'relative';
        container.appendChild(overlay.firstElementChild);

        try {
            const html = await fetchPartial(url + (url.includes('?') ? '&' : '?') + '_defer=1');
            container.innerHTML = html;
            container.dataset.deferLoad = 'loaded';

            // Inicializar paginación AJAX dentro del contenedor recién cargado
            bindPagination(container);

        } catch (err) {
            console.error('[DeferLoader] Error cargando:', url, err);
            container.innerHTML = ERROR_HTML(
                `Error al cargar los datos. (${err.message})`
            );
        }
    }

    // ─── Overlay translúcido para recargas de paginación ─────────────────────
    function showLoadingOverlay(container) {
        // Eliminar overlay previo si existe
        container.querySelector('.defer-overlay')?.remove();
        const overlay = document.createElement('div');
        overlay.innerHTML = OVERLAY_HTML;
        container.appendChild(overlay.firstElementChild);
    }

    // ─── Paginación AJAX por Event Delegation ─────────────────────────────────
    function bindPagination(container) {
        container.addEventListener('click', async (e) => {
            // Interceptar solo clics en enlaces de paginación
            const link = e.target.closest('[data-paginate-link], .pagination a, nav[role="navigation"] a');
            if (!link) return;

            // Verificar que el enlace pertenece a este contenedor
            if (!container.contains(link)) return;

            e.preventDefault();

            const url = link.getAttribute('href');
            if (!url || url === '#') return;

            // Scroll suave al tope del contenedor
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });

            showLoadingOverlay(container);

            try {
                const html = await fetchPartial(url + (url.includes('?') ? '&' : '?') + '_defer=1');
                container.innerHTML = html;

                // Volver a bindear paginación en el nuevo contenido
                bindPagination(container);

                // Actualizar la URL del navegador sin recargar
                history.pushState({}, '', url);

            } catch (err) {
                console.error('[DeferLoader] Error paginando:', url, err);
                container.innerHTML = ERROR_HTML(`Error al cargar la página. (${err.message})`);
            }
        });
    }

    // ─── Inicialización ───────────────────────────────────────────────────────
    function init() {
        injectStyles();

        const containers = document.querySelectorAll('[data-defer-load="true"]');

        if (containers.length === 0) return;

        containers.forEach(container => {
            loadContainer(container);
        });

        // Soporte para navegación Atrás/Adelante del navegador
        window.addEventListener('popstate', () => {
            containers.forEach(container => {
                if (container.dataset.deferLoad === 'loaded') {
                    container.dataset.deferLoad = 'true'; // reset
                    loadContainer(container);
                }
            });
        });
    }

    // API pública
    return { init, loadContainer, fetchPartial };

})();

// Ejecutar cuando el DOM está listo
document.addEventListener('DOMContentLoaded', () => DeferLoader.init());
