(function () {
    if (window.__snapticMotionInit) return;
    window.__snapticMotionInit = true;

    const style = document.createElement('style');
    style.textContent = `
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .snaptic-word-mask { display: inline-block; overflow: hidden; vertical-align: bottom; padding-bottom: 0.08em; margin-bottom: -0.08em; }
        .snaptic-word { display: inline-block; will-change: transform, opacity; }
        @keyframes snapticWordIn {
            from { opacity: 0; transform: translate3d(0, 110%, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes snapticFadeUp {
            from { opacity: 0; transform: translate3d(0, 18px, 0) scale(0.985); }
            to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }
        .snaptic-anim-word {
            animation: snapticWordIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .snaptic-anim-item {
            animation: snapticFadeUp 0.56s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .snaptic-click-ripple {
            position: fixed;
            width: 26px;
            height: 26px;
            margin-left: -13px;
            margin-top: -13px;
            border-radius: 9999px;
            border: 1.5px solid rgba(78, 19, 29, 0.58);
            background: radial-gradient(circle, rgba(254, 215, 184, 0.42) 0%, transparent 72%);
            pointer-events: none;
            z-index: 9999;
            will-change: transform, opacity;
        }
        .snaptic-save-toast {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(20, 27, 52, 0.28);
            backdrop-filter: blur(4px);
            pointer-events: none;
        }
        .snaptic-mag-btn {
            position: relative;
            overflow: hidden;
            will-change: transform;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.28s ease;
        }
        .snaptic-mag-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 25%, rgba(255, 255, 255, 0.28) 50%, transparent 75%);
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .snaptic-mag-btn:hover::after {
            transform: translate3d(120%, 0, 0);
        }
        .snaptic-mag-btn svg {
            transition: transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .snaptic-mag-btn:hover svg:first-child {
            transform: rotate(90deg) scale(1.12);
        }
        .snaptic-mag-btn:hover svg:last-child:not(:first-child) {
            transform: translate3d(4px, 0, 0);
        }
        .snaptic-pill-hover {
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.22s ease, box-shadow 0.22s ease;
            will-change: transform;
        }
        .snaptic-pill-hover:hover {
            transform: translate3d(0, -2px, 0) scale(1.02);
            border-color: rgba(78, 19, 29, 0.38);
            box-shadow: 0 8px 20px -6px rgba(78, 19, 29, 0.14);
        }
        .snaptic-card-hover {
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
            will-change: transform;
        }
        .snaptic-card-hover:hover {
            transform: translate3d(0, -4px, 0) scale(1.008);
        }
        #framesGrid, #katalog .grid { position: relative; z-index: 1; }
    `;
    document.head.appendChild(style);

    const io = ('IntersectionObserver' in window) ? new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            io.unobserve(el);
            if (el.dataset.snapticRole === 'heading') {
                el.querySelectorAll('.snaptic-word').forEach((w, idx) => {
                    w.style.animationDelay = `${idx * 45}ms`;
                    w.classList.add('snaptic-anim-word');
                });
            } else {
                el.style.animationDelay = `${el.dataset.snapticDelay || 0}ms`;
                el.classList.add('snaptic-anim-item');
            }
        });
    }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' }) : null;

    function splitHeadingWords(el) {
        if (el.dataset.wordsSplit || el.closest('#snaptic-splash')) return;
        el.dataset.wordsSplit = '1';
        const wrapTextNode = (node) => {
            const text = node.nodeValue;
            if (!text || !text.trim()) return;
            const frag = document.createDocumentFragment();
            text.split(/(\s+)/).forEach(part => {
                if (!part) return;
                if (/^\s+$/.test(part)) {
                    frag.appendChild(document.createTextNode(part));
                } else {
                    const mask = document.createElement('span');
                    mask.className = 'snaptic-word-mask';
                    const word = document.createElement('span');
                    word.className = 'snaptic-word';
                    word.textContent = part;
                    mask.appendChild(word);
                    frag.appendChild(mask);
                }
            });
            node.parentNode.replaceChild(frag, node);
        };
        const walk = (node) => {
            if (node.nodeType === Node.TEXT_NODE) wrapTextNode(node);
            else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') Array.from(node.childNodes).forEach(walk);
        };
        walk(el);
    }

    function runInstantAnimations(root = document) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        // 1. Pastikan dropdown filter selalu di lapisan paling atas
        root.querySelectorAll('main button').forEach(btn => {
            if ((btn.textContent || '').includes('Semua Tata Letak') || btn.hasAttribute('aria-expanded')) {
                const wrapper = btn.closest('.relative');
                if (wrapper) {
                    wrapper.style.position = 'relative';
                    wrapper.style.zIndex = '45';
                }
            }
        });

        // 2. Judul per kata (langsung jalan saat masuk halaman)
        root.querySelectorAll('h1, h2').forEach(heading => {
            if (heading.dataset.headingDone || heading.closest('#snaptic-splash') || heading.closest('header')) return;
            heading.dataset.headingDone = '1';
            splitHeadingWords(heading);
            const words = heading.querySelectorAll('.snaptic-word');
            if (!words.length) return;
            const inViewNow = heading.getBoundingClientRect().top < window.innerHeight * 0.96;
            if (inViewNow || !io) {
                words.forEach((w, idx) => {
                    w.style.animationDelay = `${idx * 45}ms`;
                    w.classList.add('snaptic-anim-word');
                });
            } else {
                heading.dataset.snapticRole = 'heading';
                io.observe(heading);
            }
        });

        // 3. Stagger elemen paragraf, form, dan tombol utama
        ['main section', 'form', '.max-w-7xl', '.max-w-md'].forEach(sel => {
            root.querySelectorAll(sel).forEach(container => {
                if (container.dataset.staggerDone || container.closest('#snaptic-splash')) return;
                const items = Array.from(container.querySelectorAll(':scope > p, :scope > div > p, :scope > div > div > p, :scope > .space-y-4 > div, :scope > .space-y-5 > div, :scope > .space-y-3 > details, :scope > div > .flex-wrap, :scope > button[type="submit"], :scope > div > button[type="submit"]'))
                    .filter(el => !el.closest('#snaptic-splash') && el.offsetHeight > 0);
                if (!items.length) return;
                container.dataset.staggerDone = '1';
                items.forEach((el, idx) => {
                    const delay = (idx % 6) * 55;
                    const inViewNow = el.getBoundingClientRect().top < window.innerHeight * 0.96;
                    if (inViewNow || !io) {
                        el.style.animationDelay = `${delay}ms`;
                        el.classList.add('snaptic-anim-item');
                    } else {
                        el.dataset.snapticDelay = String(delay);
                        io.observe(el);
                    }
                });
            });
        });

        // 4. Kartu (muncul berurutan + hover lift)
        const cards = Array.from(new Set(root.querySelectorAll('.luxury-card, .frame-card, #katalog .grid > div, #pengalaman .grid > div, .grid > .group, .rounded-3xl.bg-\\[\\#FFFFFF\\], .rounded-2xl.bg-\\[\\#FFFFFF\\]')))
            .filter(c => !c.closest('header') && !c.closest('#snaptic-splash'));
        cards.forEach((card, i) => {
            if (card.dataset.cardDone) return;
            card.dataset.cardDone = '1';
            card.classList.add('snaptic-card-hover');
            const delay = (i % 4) * 65;
            const inViewNow = card.getBoundingClientRect().top < window.innerHeight * 0.96;
            if (inViewNow || !io) {
                card.style.animationDelay = `${delay}ms`;
                card.classList.add('snaptic-anim-item');
            } else {
                card.dataset.snapticDelay = String(delay);
                io.observe(card);
            }
        });

        // 5. Magnetic Hover & Shimmer pada semua tombol
        root.querySelectorAll('a.rounded-full, button.rounded-full, a.btn-burgundy, button[type="submit"], .slot-pill').forEach(btn => {
            if (btn.dataset.magBound || btn.closest('#snaptic-splash')) return;
            btn.dataset.magBound = '1';
            btn.classList.add('snaptic-mag-btn');

            btn.addEventListener('mousemove', e => {
                const rect = btn.getBoundingClientRect();
                const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.14;
                const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.18;
                btn.style.transform = `translate3d(${dx.toFixed(1)}px, ${(dy - 2).toFixed(1)}px, 0) scale(1.025)`;
            }, { passive: true });

            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'translate3d(0, 0, 0) scale(1)';
            });
        });

        // 6. Hover lift pada badge, pill & input
        root.querySelectorAll('main .inline-flex.rounded-full, main input[type="text"], main input[type="email"], main input[type="password"], main select').forEach(el => {
            if (el.matches('a, button') || el.closest('#snaptic-splash')) return;
            el.classList.add('snaptic-pill-hover');
        });

        // 7. Navbar gliding pill
        const navList = document.getElementById('snaptic-nav-list');
        const navGlide = document.getElementById('snaptic-nav-glide');
        const navItems = navList ? navList.querySelectorAll('[data-nav-item]') : [];
        if (navList && navGlide && navItems.length && !navList.dataset.glideBound) {
            navList.dataset.glideBound = '1';
            navGlide.style.transition = 'transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), width 0.26s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease';
            navItems.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    navGlide.style.opacity = '1';
                    navGlide.style.width = `${item.offsetWidth}px`;
                    navGlide.style.transform = `translate3d(${item.offsetLeft}px, 0, 0)`;
                });
            });
            navList.addEventListener('mouseleave', () => { navGlide.style.opacity = '0'; });
        }

        // 8. Grid shared layout highlight
        root.querySelectorAll('main .grid').forEach(grid => {
            const children = Array.from(grid.children).filter(el => el.offsetHeight > 40);
            if (children.length < 2 || grid.dataset.glideGrid) return;
            grid.dataset.glideGrid = '1';
            grid.classList.add('relative');

            const glowPill = document.createElement('div');
            glowPill.setAttribute('aria-hidden', 'true');
            glowPill.className = 'pointer-events-none absolute top-0 left-0 rounded-3xl bg-[#4E131D]/[0.045] ring-1 ring-[#4E131D]/15 opacity-0 -z-10';
            glowPill.style.transition = 'transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), width 0.3s cubic-bezier(0.22, 1, 0.36, 1), height 0.3s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease';
            grid.appendChild(glowPill);

            children.forEach(cell => {
                cell.addEventListener('mouseenter', () => {
                    glowPill.style.opacity = '1';
                    glowPill.style.width = `${cell.offsetWidth + 12}px`;
                    glowPill.style.height = `${cell.offsetHeight + 12}px`;
                    glowPill.style.transform = `translate3d(${cell.offsetLeft - 6}px, ${cell.offsetTop - 6}px, 0)`;
                });
            });
            grid.addEventListener('mouseleave', () => { glowPill.style.opacity = '0'; });
        });
    }

    // Jalankan seketika saat DOM siap (tanpa menunggu CDN)
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => runInstantAnimations(document), { once: true });
    } else {
        runInstantAnimations(document);
    }

    window.addEventListener('pageshow', () => runInstantAnimations(document));

    // Pantau perubahan DOM dinamis (misalnya saat filter katalog/frame dimuat)
    const startObserver = () => {
        if (!document.body || window.__snapticObserver) return;
        let timer = null;
        window.__snapticObserver = new MutationObserver(() => {
            clearTimeout(timer);
            timer = setTimeout(() => runInstantAnimations(document), 50);
        });
        window.__snapticObserver.observe(document.body, { childList: true, subtree: true });
    };
    if (document.body) startObserver();
    else document.addEventListener('DOMContentLoaded', startObserver, { once: true });

    // Efek klik ripple & feedback simpan ke galeri (native Web Animations API)
    document.addEventListener('pointerdown', e => {
        const ripple = document.createElement('span');
        ripple.className = 'snaptic-click-ripple';
        ripple.style.left = `${e.clientX}px`;
        ripple.style.top = `${e.clientY}px`;
        document.body.appendChild(ripple);
        if (ripple.animate) {
            ripple.animate([
                { transform: 'scale(0.35)', opacity: 0.88 },
                { transform: 'scale(2.5)', opacity: 0 }
            ], { duration: 450, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }).onfinish = () => ripple.remove();
        } else {
            setTimeout(() => ripple.remove(), 420);
        }

        const clickable = e.target.closest('a, button, summary, label[for]');
        if (clickable) {
            if (clickable.animate) {
                clickable.animate([
                    { transform: 'scale(1)' },
                    { transform: 'scale(0.95)' },
                    { transform: 'scale(1)' }
                ], { duration: 240, easing: 'cubic-bezier(0.34, 1.56, 0.64, 1)' });
            }
            const labelTxt = (clickable.textContent || '').toLowerCase();
            if (labelTxt.includes('simpan') && (labelTxt.includes('galeri') || labelTxt.includes('hasil') || labelTxt.includes('foto') || clickable.id?.toLowerCase().includes('save'))) {
                showLuxurySaveFeedback();
            }
        }
    }, { passive: true });

    function showLuxurySaveFeedback() {
        if (document.getElementById('snaptic-save-feedback')) return;
        const overlay = document.createElement('div');
        overlay.id = 'snaptic-save-feedback';
        overlay.className = 'snaptic-save-toast';
        overlay.innerHTML = `
            <div class="px-6 py-4 rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_24px_60px_rgba(20,27,52,0.24)] flex items-center gap-3.5">
                <span class="w-9 h-9 rounded-full bg-[#4E131D] text-[#FFFFFF] flex items-center justify-center ring-1 ring-[#FFFFFF]/25">
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" stroke-opacity="0.25"/><path d="M21 12a9 9 0 00-9-9" stroke-linecap="round"/>
                    </svg>
                </span>
                <div>
                    <p class="font-mono text-[9px] uppercase tracking-[0.22em] text-[#4E131D]">Snaptic Archive</p>
                    <p class="font-serif italic text-base text-[#141B34]">Menyimpan ke Galeri...</p>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
        if (overlay.animate) {
            overlay.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 200 });
            overlay.firstElementChild.animate([
                { transform: 'translate3d(0, 14px, 0) scale(0.94)' },
                { transform: 'translate3d(0, 0, 0) scale(1)' }
            ], { duration: 300, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' });
        }
        setTimeout(() => overlay.remove(), 4500);
    }

    // Muat Lenis & GSAP Parallax di latar belakang secara non-blocking
    function loadOptional(src, cb) {
        const s = document.createElement('script');
        s.src = src;
        s.async = true;
        s.onload = cb;
        document.head.appendChild(s);
    }
    loadOptional('https://unpkg.com/lenis@1.1.20/dist/lenis.min.js', () => {
        if (!window.Lenis) return;
        const lenis = new Lenis({ lerp: 0.09, smoothWheel: true, wheelMultiplier: 0.95 });
        function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
        requestAnimationFrame(raf);
    });
})();