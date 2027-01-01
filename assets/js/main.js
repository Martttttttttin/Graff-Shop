
const AJAX_URL = (location.pathname.includes('/pages/') ? '../../' : '') + 'ajax/carrito_handler.php';
const WA_NUMBER = '51945331391';

/* ── MENÚ Y HEADER ─────────────────────────────────────────── */
function toggleMenu() {
    document.getElementById('menuOverlay').classList.toggle('open');
    document.body.style.overflow = document.getElementById('menuOverlay').classList.contains('open') ? 'hidden' : '';
}

/* ── PANTALLA DE CARGA ─────────────────────────────────────── */
(function() {
    const overlay = document.getElementById('loadingOverlay');
    if (!overlay) return;
    const imgEstado = document.getElementById('loadingEstado');
    const imgLogo = document.getElementById('loadingLogo');
    const imgEmNegro = document.getElementById('loadingEmNegro');
    const images = [imgEstado, imgLogo, imgEmNegro];
    const duration = 300;

    function animateSequence() {
        overlay.classList.add('active');
        let i = 0;

        function showNext() {
            if (i > 0) images[i - 1].classList.remove('show');
            if (i < images.length) {
                images[i].classList.add('show');
                setTimeout(function() {
                    images[i].classList.remove('show');
                    i++;
                    setTimeout(showNext, 50);
                }, duration);
            } else {
                setTimeout(function() {
                    overlay.classList.remove('active');
                }, duration);
            }
        }

        showNext();
    }

    const FLAG = 'loadingFromMenu';
    const getFlag = () => { try { return sessionStorage.getItem(FLAG); } catch (e) { return null; } };
    const setFlag = () => { try { sessionStorage.setItem(FLAG, '1'); } catch (e) {} };
    const clearFlag = () => { try { sessionStorage.removeItem(FLAG); } catch (e) {} };

    // Al navegar desde el menú hamburguesa, marcar para reproducir la carga una sola vez al llegar
    document.addEventListener('click', function(e) {
        const link = e.target.closest('.menu-link');
        if (!link || !link.href || link.href === '#') return;
        const dest = new URL(link.href);
        if (dest.pathname + dest.search !== location.pathname + location.search) setFlag();
    });

    function shouldAnimate() {
        if (getFlag() === '1') {
            clearFlag();
            return true;
        }
        // Solo al entrar al sitio; navegaciones internas (filtros, enlaces, etc.) no la repiten
        try {
            return !document.referrer || new URL(document.referrer).origin !== location.origin;
        } catch (e) {
            return true;
        }
    }

    if (shouldAnimate()) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', animateSequence);
        } else {
            animateSequence();
        }
    }
})();

/* ── DETALLE DE PRODUCTO ────────────────────────────────────── */
function changeDetalleQty(delta) {
    const inp = document.getElementById('detalleQty');
    if (!inp) return;
    let val = parseInt(inp.value) + delta;
    if (val < 1) val = 1;
    inp.value = val;
}

/* ── FILTROS AJAX (CATÁLOGO Y OFERTAS) ──────────────────────── */
function initAjaxFilters() {
    const configs = [
        {
            bar: 'filterBar', grid: 'productGrid', count: 'productCount', empty: 'noResults',
            input: 'searchInput', modo: 'catalogo',
            countText: total => String(total),
            label: total => ' producto' + (total !== 1 ? 's' : '') + ' encontrado' + (total !== 1 ? 's' : '')
        },
        {
            bar: 'promoFilterBar', grid: 'promoGrid', count: 'promoCount', empty: 'promoNoResults',
            modo: 'promo',
            countText: total => total + ' oferta' + (total !== 1 ? 's' : '') + ' disponible' + (total !== 1 ? 's' : ''),
            label: null
        }
    ];

    configs.forEach(cfg => {
        const bar  = document.getElementById(cfg.bar);
        const grid = document.getElementById(cfg.grid);
        if (!grid) return;

        const input = cfg.input ? document.getElementById(cfg.input) : null;
        let cat   = bar?.querySelector('.filter-btn.active')?.dataset.cat || '0';
        let timer = null;

        async function apply() {
            const params = { modo: cfg.modo, cat };
            if (input) params.q = input.value.trim();
            grid.style.opacity = '0.5';
            try {
                const url = AJAX_URL.replace('carrito_handler.php', 'filtro_categorias.php') + '?' + new URLSearchParams(params);
                const data = await (await fetch(url)).json();
                grid.innerHTML = data.html;

                const count = document.getElementById(cfg.count);
                if (count) {
                    count.textContent = cfg.countText(data.total);
                    if (cfg.label) {
                        const texts = [...count.parentElement.childNodes]
                            .filter(n => n.nodeType === 3 && n.nodeValue.trim() !== '');
                        if (texts[0]) texts[0].nodeValue = cfg.label(data.total);
                    }
                }
                const empty = document.getElementById(cfg.empty);
                if (empty) empty.classList.toggle('d-none', data.total > 0);
            } catch (err) {
                console.error('Error al filtrar:', err);
            } finally {
                grid.style.opacity = '1';
            }
        }

        bar?.addEventListener('click', function(e) {
            const btn = e.target.closest('.filter-btn');
            if (!btn) return;
            e.preventDefault();
            cat = btn.dataset.cat || '0';
            bar.querySelectorAll('.filter-btn').forEach(b => b.classList.toggle('active', b === btn));
            apply();
        });

        input?.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(apply, 200);
        });
    });
}

/* ── CARRITO COMPARTIDO ────────────────────────────────────── */
function rutaImagenCarrito(imagen) {
    if (!imagen) return '';
    if (/^https?:\/\//i.test(imagen) || imagen.startsWith('/')) return imagen;
    const base = location.pathname.includes('/pages/') ? '../../' : '';
    return base + imagen.replace(/^(\.\.\/)+/, '');
}

function agregarCarrito(btn, id, nombre, precio, imagen, cantidad = 1) {
    const data = new FormData();
    data.append('accion',   'agregar');
    data.append('id',       id);
    data.append('nombre',   nombre);
    data.append('precio',   precio);
    data.append('imagen',   imagen.replace(/^(\.\.\/)+/, ''));
    data.append('cantidad', cantidad);

    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            if (!res.ok) return;
            const original = btn.innerHTML;
            btn.classList.add('added');
            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check preview-icon"><path d="M20 6 9 17l-5-5"/></svg> ¡Listo!';
            setTimeout(() => {
                btn.classList.remove('added');
                btn.innerHTML = original;
            }, 1800);
            mostrarToast(`${nombre} agregado al carrito`);
            actualizarBadge(res.cantidad);
            renderCartOffcanvas(res.items);
        });
}

const CHECK_SVG = '<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check preview-icon"><path d="M20 6 9 17l-5-5"/></svg>';

function mostrarToast(msg) {
    let stack = document.getElementById('toastStack');
    if (!stack) {
        stack = document.createElement('div');
        stack.id = 'toastStack';
        stack.className = 'toast-stack';
        document.body.appendChild(stack);
    }
    const item = document.createElement('div');
    item.className = 'toast-stack-item';
    item.innerHTML = CHECK_SVG;
    const span = document.createElement('span');
    span.textContent = msg;
    item.appendChild(span);
    stack.appendChild(item);
    setTimeout(() => {
        item.classList.add('hide');
        setTimeout(() => item.remove(), 300);
    }, 2600);
}

function actualizarBadge(total) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    badge.textContent = total;
    badge.style.display = total > 0 ? 'flex' : 'none';

    // El botón flotante del carrito aparece solo cuando hay productos en el carrito
    const floatBtn = document.querySelector('.floating-cart-btn');
    if (floatBtn) floatBtn.style.display = total > 0 ? 'flex' : 'none';
}

function renderCartOffcanvas(items) {
    const container = document.getElementById('cartItemsContainer');
    if (!container) return;
    const footer = document.getElementById('cartFooter');
    const emptyMsg = document.getElementById('cartEmptyMsg');
    const totalEl = document.getElementById('cartTotal');

    if (!items || items.length === 0) {
        if (emptyMsg) emptyMsg.style.display = 'block';
        if (footer) footer.style.display = 'none';
        container.querySelectorAll('.cart-item-row').forEach(r => r.remove());
        return;
    }

    if (emptyMsg) emptyMsg.style.display = 'none';
    if (footer) footer.style.display = 'block';

    container.querySelectorAll('.cart-item-row').forEach(r => r.remove());

    let subtotal = 0;
    items.forEach(item => {
        subtotal += item.precio * item.cantidad;
        const row = document.createElement('div');
        row.className = 'cart-item-row d-flex gap-2 mb-3 pb-3 border-bottom';
        row.style.borderColor = 'var(--border)';
        row.innerHTML = `
            <img src="${rutaImagenCarrito(item.imagen)}" alt="${item.nombre}" style="width:60px; height:60px; object-fit:cover; border-radius:4px;">
            <div class="flex-grow-1">
                <div style="font-family:'Clash Display'; font-size:.85rem; font-weight:500; color:var(--ink-black);">${item.nombre}</div>
                <div style="font-family:'Clash Display'; font-size:.8rem; color:var(--muted);">Cant: ${item.cantidad}</div>
                <div style="font-family:'Clash Display'; font-size:.85rem; font-weight:700; color:var(--ink-black);">S/ ${(item.precio * item.cantidad).toFixed(2)}</div>
            </div>
            <button class="btn btn-sm text-danger" onclick="eliminarDelCarrito(${item.id})"><i class="bi bi-trash"></i></button>
        `;
        container.appendChild(row);
    });

    if (totalEl) totalEl.textContent = 'S/ ' + subtotal.toFixed(2);
}

function eliminarDelCarrito(id) {
    const data = new FormData();
    data.append('accion', 'eliminar');
    data.append('id', id);
    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                actualizarBadge(res.cantidad);
                renderCartOffcanvas(res.carrito);
            }
        });
}

/* ── PÁGINA DE CARRITO ─────────────────────────────────────── */
function obtenerDatosCliente() {
    const form = document.getElementById('datosCliente');
    if (!form) return null;
    const datos = {
        nombre:    document.getElementById('cliNombre')?.value.trim() || '',
        apellido:  document.getElementById('cliApellido')?.value.trim() || '',
        ubicacion: document.getElementById('cliUbicacion')?.value.trim() || '',
        dni:       document.getElementById('cliDni')?.value.trim() || ''
    };
    return Object.values(datos).every(Boolean) ? datos : null;
}

function generarLinkWA() {
    const btnWA = document.getElementById('btnWhatsapp');
    if (!btnWA) return;
    const datos = obtenerDatosCliente();
    if (document.getElementById('datosCliente') && !datos) {
        btnWA.href = '#';
        return;
    }
    fetch(AJAX_URL + '?accion=obtener')
        .then(r => r.json())
        .then(res => {
            if (!res.ok || !res.items.length) return;
            let msg = '🎨 *Pedido — Estado Mental Graff Shop*\n\n';
            res.items.forEach(i => {
                msg += `• ${i.nombre} x${i.cantidad} = S/ ${(i.precio * i.cantidad).toFixed(2)}\n`;
            });
            msg += `\n*Total: S/ ${res.subtotal.toFixed(2)}*`;
            if (datos) {
                msg += `\n\n*Datos del cliente*\nNombre: ${datos.nombre} ${datos.apellido}\nUbicación: ${datos.ubicacion}\nDNI: ${datos.dni}`;
            }
            btnWA.href = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(msg)}`;
        });
}

function initCheckoutForm() {
    const form = document.getElementById('datosCliente');
    const btnWA = document.getElementById('btnWhatsapp');
    if (!form || !btnWA) return;

    function actualizarBoton() {
        const listo = !!obtenerDatosCliente();
        btnWA.classList.toggle('disabled', !listo);
        btnWA.setAttribute('aria-disabled', String(!listo));
        btnWA.tabIndex = listo ? 0 : -1;
        if (listo) generarLinkWA();
        else btnWA.href = '#';
    }

    form.addEventListener('input', actualizarBoton);
    btnWA.addEventListener('click', function(e) {
        if (!obtenerDatosCliente()) e.preventDefault();
    });
    actualizarBoton();
}

function actualizarCantidad(id, delta) {
    const qtyEl = document.getElementById(`qty-${id}`);
    let val = parseInt(qtyEl.textContent) + delta;
    if (val < 1) { eliminarItem(id); return; }
    qtyEl.textContent = val;
    setCantidad(id, val);
}

function setCantidad(id, val) {
    val = parseInt(val);
    if (isNaN(val) || val < 1) val = 1;

    const data = new FormData();
    data.append('accion',   'actualizar');
    data.append('id',       id);
    data.append('cantidad', val);

    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => { if (res.ok) recalcularUI(res.carrito); });
}

function eliminarItem(id) {
    const row = document.getElementById(`row-${id}`);
    if (row) { row.style.opacity = '0'; row.style.transition = 'opacity .3s'; }

    const data = new FormData();
    data.append('accion', 'eliminar');
    data.append('id',     id);

    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                setTimeout(() => {
                    if (row) row.remove();
                    recalcularUI(res.carrito);
                    if (Object.keys(res.carrito).length === 0) location.reload();
                }, 300);
            }
        });
}

function vaciarCarrito() {
    document.getElementById('confirmToast').classList.add('show');
    document.getElementById('confirmBackdrop').classList.add('show');
}

function cerrarConfirmToast() {
    document.getElementById('confirmToast').classList.remove('show');
    document.getElementById('confirmBackdrop').classList.remove('show');
}

function confirmVaciar() {
    cerrarConfirmToast();
    const data = new FormData();
    data.append('accion', 'vaciar');
    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(() => location.reload());
}

function recalcularUI(carrito) {
    const items = Object.values(carrito);
    let subtotal = 0;
    let cantTotal = 0;

    items.forEach(i => {
        const sub = i.precio * i.cantidad;
        subtotal  += sub;
        cantTotal += i.cantidad;

        const subEl = document.getElementById(`sub-${i.id}`);
        const qtyEl = document.getElementById(`qty-${i.id}`);
        if (subEl) subEl.textContent = 'S/ ' + sub.toFixed(2);
        if (qtyEl) qtyEl.textContent = i.cantidad;
    });

    document.getElementById('sumCant').textContent  = cantTotal;
    document.getElementById('sumSub').textContent   = subtotal.toFixed(2);
    document.getElementById('sumTotal').textContent = subtotal.toFixed(2);
    const totalMain = document.getElementById('cartTotalMain');
    if (totalMain) totalMain.textContent = subtotal.toFixed(2);

    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = cantTotal;
        badge.style.display = cantTotal > 0 ? 'flex' : 'none';
    }

    const countBadge = document.getElementById('cartItemsCount');
    if (countBadge) countBadge.textContent = cantTotal + ' ítem' + (cantTotal !== 1 ? 's' : '');

    generarLinkWA();
}

/* ── GALERÍA: LIGHTBOX ─────────────────────────────────────── */
function initGalleryLightbox() {
    const items = [...document.querySelectorAll('[data-lightbox-item]')];
    if (!items.length) return;

    const images = items.map(item => {
        const img = item.querySelector('img');
        return { src: img.getAttribute('src'), alt: img.getAttribute('alt') };
    });

    const lightbox = document.createElement('div');
    lightbox.className = 'gallery-lightbox';
    lightbox.setAttribute('role', 'dialog');
    lightbox.setAttribute('aria-modal', 'true');
    lightbox.innerHTML = `
        <button class="lightbox-close" type="button" aria-label="Cerrar"><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x preview-icon"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
        <button class="lightbox-nav lightbox-prev" type="button" aria-label="Anterior"><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left preview-icon"><path d="m15 18-6-6 6-6"/></svg></button>
        <figure class="lightbox-figure">
            <img class="lightbox-img" src="" alt="">
            <figcaption class="lightbox-caption"></figcaption>
        </figure>
        <button class="lightbox-nav lightbox-next" type="button" aria-label="Siguiente"><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right preview-icon"><path d="m9 18 6-6-6-6"/></svg></button>
    `;
    document.body.appendChild(lightbox);

    const imgEl = lightbox.querySelector('.lightbox-img');
    const captionEl = lightbox.querySelector('.lightbox-caption');
    let current = 0;

    function render(index) {
        current = (index + images.length) % images.length;
        imgEl.src = images[current].src;
        imgEl.alt = images[current].alt;
        captionEl.textContent = images[current].alt;
    }

    function open(index) {
        render(index);
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function close() {
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
    }

    items.forEach((item, i) => item.addEventListener('click', () => open(i)));

    lightbox.querySelector('.lightbox-close').addEventListener('click', close);
    lightbox.querySelector('.lightbox-prev').addEventListener('click', e => { e.stopPropagation(); render(current - 1); });
    lightbox.querySelector('.lightbox-next').addEventListener('click', e => { e.stopPropagation(); render(current + 1); });
    lightbox.addEventListener('click', e => {
        if (e.target === lightbox || e.target.classList.contains('lightbox-figure')) close();
    });

    document.addEventListener('keydown', e => {
        if (!lightbox.classList.contains('open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') render(current - 1);
        if (e.key === 'ArrowRight') render(current + 1);
    });
}

/* ── DESCRIPCIÓN PLEGABLE DEL DETALLE ──────────────────────── */
function initDetailDescription() {
    const toggle = document.getElementById('detailDescToggle');
    const card = document.getElementById('detailDescCard');
    if (!toggle || !card || !window.matchMedia('(max-width: 768px)').matches) return;
    toggle.addEventListener('click', function() {
        const collapsed = card.classList.toggle('collapsed');
        toggle.setAttribute('aria-expanded', String(!collapsed));
    });
}

/* ── VISIBILIDAD DEL CHAT SEGÚN EL HERO ────────────────────── */
function initChatHeroVisibility() {
    const hero = document.getElementById('hero');
    if (!hero) return;
    function actualizar() {
        document.body.classList.toggle('hero-visible', hero.getBoundingClientRect().bottom > 0);
    }
    actualizar();
    window.addEventListener('scroll', actualizar, { passive: true });
    window.addEventListener('resize', actualizar);
}

/* ── CIERRE DEL WIDGET DE CHAT ─────────────────────────────── */
function initChatClose() {
    function enlazar() {
        const close  = document.querySelector('.n8n-chat .chat-close-button');
        const toggle = document.querySelector('.n8n-chat .chat-window-toggle');
        if (!close || !toggle) return false;
        close.addEventListener('click', function(e) {
            e.stopPropagation();
            toggle.style.setProperty('display', 'inline-flex', 'important');
            toggle.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, view: window }));
            toggle.style.removeProperty('display');
        });
        return true;
    }

    if (enlazar()) return;
    const obs = new MutationObserver(() => { if (enlazar()) obs.disconnect(); });
    obs.observe(document.body, { childList: true, subtree: true });
}

/* ── INICIALIZACIÓN ────────────────────────────────────────── */
function initMain() {
    // Ocultar header al hacer scroll
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', () => {
            header.classList.toggle('hide', window.pageYOffset > 50);
        });
    }

    // Resaltar enlace activo en la navbar según scroll
    const sections = document.querySelectorAll('section[id], body[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    if (sections.length && navLinks.length) {
        const navObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + entry.target.id) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, { threshold: 0.4 });
        sections.forEach(s => navObserver.observe(s));
    }

    // Ocultar botón flotante del carrito cuando el footer entra en vista
    const fBtn = document.querySelector('.floating-cart-btn');
    const fter = document.querySelector('.site-footer');
    if (fBtn && fter) {
        window.addEventListener('scroll', () => {
            const fterTop = fter.getBoundingClientRect().top;
            fBtn.style.opacity = fterTop < window.innerHeight ? '0' : '1';
            fBtn.style.pointerEvents = fterTop < window.innerHeight ? 'none' : 'auto';
        });
    }

    // Cargar carrito al abrir offcanvas
    document.getElementById('cartOffcanvas')?.addEventListener('show.bs.offcanvas', () => {
        fetch(AJAX_URL + '?accion=obtener')
            .then(r => r.json())
            .then(res => {
                if (res.ok) renderCartOffcanvas(res.items);
            });
    });

    // Formulario de datos y enlace de WhatsApp en la página del carrito
    initCheckoutForm();

    // Lightbox de la galería
    initGalleryLightbox();

    // Filtros AJAX del catálogo y de promociones
    initAjaxFilters();

    // Descripción plegable en el detalle
    initDetailDescription();

    // Cierre del widget de chat y visibilidad según el hero
    initChatClose();
    initChatHeroVisibility();


    // Sincronizar contador del carrito en todas las páginas
    fetch(AJAX_URL + '?accion=obtener')
        .then(r => r.json())
        .then(res => { if (res.ok) actualizarBadge(res.cantidad); });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMain);
} else {
    initMain();
}