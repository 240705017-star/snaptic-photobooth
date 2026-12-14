(function () {
    if (window.__snapticMotionInit) return;
    window.__snapticMotionInit = true;

    const style = document.createElement('style');
    style.textContent = `
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .snaptic-word-mask { display: inline-block; overflow: hidden; vertical-align: bottom; padding-bottom: 0.08em; margin-bottom: -0.08em; }
        .snaptic-word { display: inline-block; will-change: transform, opacity; }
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
        /* Luxury Shimmer & Playful Micro-Hover for all Buttons, Pills & Badges */
        .snaptic-mag-btn {
            position: relative;
            overflow: hidden;
            will-change: transform;
        }
        .snaptic-mag-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 25%, rgba(255, 255, 255, 0.26) 50%, transparent 75%);
            transform: translate3d(-120%, 0, 0);
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .snaptic-mag-btn:hover::after {
            transform: translate3d(120%, 0, 0);
        }
        .snaptic-mag-btn svg {
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .snaptic-mag-btn:hover svg:first-child {
            transform: rotate(90deg) scale(1.12);
        }
        .snaptic-mag-btn:hover svg:last-child:not(:first-child) {
            transform: translate3d(4px, 0, 0);
        }
        .snaptic-pill-hover {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.25s ease, box-shadow 0.25s ease;
            will-change: transform;
        }
        .snaptic-pill-hover:hover {
            transform: translate3d(0, -2px, 0) scale(1.02);
            border-color: rgba(78, 19, 29, 0.38);
            box-shadow: 0 8px 20px -6px rgba(78, 19, 29, 0.14);
        }
    `;
    document.head.appendChild(style);

    function loadScript(src) {
        return new Promise((resolve) => {
            if (document.querySelector(`script[src="${src}"]`)) return resolve();
            const s = document.createElement('script');
            s.src = src;
            s.async = true;
            s.onload = resolve;
            s.onerror = resolve;
            document.head.appendChild(s);
        });
    }

    async function bootMotion() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced) return;

        await Promise.all([
            loadScript('https://unpkg.com/lenis@1.1.20/dist/lenis.min.js'),
            loadScript('https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js'),
            loadScript('https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js'),
        ]);
        await loadScript('https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js');

        const MotionLib = window.Motion || {};
        const mAnimate = MotionLib.animate;
        const mInView = MotionLib.inView;

        // 1. LENIS SMOOTH SCROLL
        let lenis = null;
        if (window.Lenis) {
            lenis = new Lenis({ lerp: 0.085, smoothWheel: true, wheelMultiplier: 0.95 });
            document.querySelectorAll('a[href*="#"]').forEach(anchor => {
                anchor.addEventListener('click', e => {
                    const url = new URL(anchor.href, window.location.origin);
                    if (url.pathname === window.location.pathname && url.hash) {
                        const target = document.querySelector(url.hash);
                        if (target) {
                            e.preventDefault();
                            lenis.scrollTo(target, { offset: -88, duration: 1.05 });
                        }
                    }
                });
            });
        }

        // 2. GSAP + SCROLLTRIGGER (PER KATA, 1-PER-1, PARALLAX)
        if (window.gsap && window.ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);
            if (lenis) {
                lenis.on('scroll', ScrollTrigger.update);
                gsap.ticker.add(time => lenis.raf(time * 1000));
                gsap.ticker.lagSmoothing(0);
            }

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

            document.querySelectorAll('h1, h2').forEach(heading => {
                if (heading.closest('#snaptic-splash') || heading.closest('header')) return;
                splitHeadingWords(heading);
                const words = heading.querySelectorAll('.snaptic-word');
                if (!words.length) return;
                gsap.fromTo(words,
                    { yPercent: 115, opacity: 0 },
                    {
                        yPercent: 0, opacity: 1, duration: 0.72, stagger: 0.055, ease: 'power3.out', clearProps: 'transform',
                        scrollTrigger: { trigger: heading, start: 'top 92%', once: true }
                    }
                );
            });

            ['main section', 'form', '.max-w-7xl', '.max-w-md'].forEach(sel => {
                document.querySelectorAll(sel).forEach(container => {
                    if (container.dataset.staggerDone || container.closest('#snaptic-splash')) return;
                    const items = Array.from(container.querySelectorAll(':scope > p, :scope > div > p, :scope > div > div > p, :scope > .space-y-4 > div, :scope > .space-y-5 > div, :scope > .space-y-3 > details, :scope > div > .flex-wrap, :scope > button[type="submit"], :scope > div > button[type="submit"]'))
                        .filter(el => !el.closest('#snaptic-splash') && el.offsetHeight > 0);
                    if (!items.length) return;
                    container.dataset.staggerDone = '1';
                    gsap.fromTo(items,
                        { y: 18, opacity: 0 },
                        {
                            y: 0, opacity: 1, duration: 0.6, stagger: 0.075, ease: 'power2.out', clearProps: 'transform',
                            scrollTrigger: { trigger: container, start: 'top 90%', once: true }
                        }
                    );
                });
            });

            document.querySelectorAll('main section .lg\\:col-span-5, .animate-float, #katalog .grid > div:nth-child(2), #framesGrid > div:nth-child(3n+2), #strip-preview').forEach((el, idx) => {
                const offset = idx % 2 === 0 ? -16 : 14;
                gsap.fromTo(el, { y: -offset }, {
                    y: offset, ease: 'none', force3D: true,
                    scrollTrigger: { trigger: el.closest('section') || el.parentElement || el, start: 'top bottom', end: 'bottom top', scrub: 0.6 }
                });
            });
        }

        // 3. MOTION: CARD SPRING, LAYOUT GLIDE & PLAYFUL MAGNETIC HOVER FOR STATIC BUTTONS/PILLS
        if (mAnimate) {
            const cards = Array.from(new Set(document.querySelectorAll('.luxury-card, .frame-card, #katalog .grid > div, #pengalaman .grid > div, .grid > .group, .rounded-3xl.bg-\\[\\#FFFFFF\\], .rounded-2xl.bg-\\[\\#FFFFFF\\]')))
                .filter(c => !c.closest('header') && !c.closest('#snaptic-splash'));

            cards.forEach((card, i) => {
                if (card.dataset.motionCard) return;
                card.dataset.motionCard = '1';
                const runEnter = () => {
                    mAnimate(card, { opacity: [0, 1], transform: ['translate3d(0, 20px, 0) scale(0.975)', 'translate3d(0, 0, 0) scale(1)'] }, { duration: 0.52, delay: (i % 4) * 0.075, easing: [0.22, 1, 0.36, 1] });
                };
                if (mInView) { card.style.opacity = '0'; mInView(card, runEnter, { amount: 0.12 }); }
                else runEnter();

                card.addEventListener('mouseenter', () => mAnimate(card, { transform: 'translate3d(0, -4px, 0) scale(1.008)' }, { duration: 0.26, easing: [0.22, 1, 0.36, 1] }));
                card.addEventListener('mouseleave', () => mAnimate(card, { transform: 'translate3d(0, 0, 0) scale(1)' }, { duration: 0.3, easing: [0.22, 1, 0.36, 1] }));
            });

            // Magnetic + Playful Spring Hover on ALL Buttons & Action Pills across all pages
            document.querySelectorAll('a.rounded-full, button.rounded-full, a.btn-burgundy, button[type="submit"], .slot-pill').forEach(btn => {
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
                    mAnimate(btn, { transform: 'translate3d(0, 0, 0) scale(1)' }, { duration: 0.38, easing: [0.34, 1.56, 0.64, 1] });
                });
            });

            // Subtle playful hover lift on static badges, pills & form inputs
            document.querySelectorAll('main .inline-flex.rounded-full, main input[type="text"], main input[type="email"], main input[type="password"], main select').forEach(el => {
                if (el.matches('a, button') || el.closest('#snaptic-splash')) return;
                el.classList.add('snaptic-pill-hover');
            });

            // Navbar Gliding Hover Pill
            const navList = document.getElementById('snaptic-nav-list');
            const navGlide = document.getElementById('snaptic-nav-glide');
            const navItems = navList ? navList.querySelectorAll('[data-nav-item]') : [];
            if (navList && navGlide && navItems.length) {
                navItems.forEach(item => {
                    item.addEventListener('mouseenter', () => {
                        mAnimate(navGlide, { opacity: 1, transform: `translate3d(${item.offsetLeft}px, 0, 0)`, width: `${item.offsetWidth}px` }, { duration: 0.26, easing: [0.22, 1, 0.36, 1] });
                    });
                });
                navList.addEventListener('mouseleave', () => mAnimate(navGlide, { opacity: 0 }, { duration: 0.2 }));
            }

            // Shared Smooth Layout Highlight across ALL Grids
            document.querySelectorAll('main .grid').forEach(grid => {
                const children = Array.from(grid.children).filter(el => el.offsetHeight > 40);
                if (children.length < 2 || grid.dataset.glideGrid) return;
                grid.dataset.glideGrid = '1';
                grid.classList.add('relative');

                const glowPill = document.createElement('div');
                glowPill.setAttribute('aria-hidden', 'true');
                glowPill.className = 'pointer-events-none absolute top-0 left-0 rounded-3xl bg-[#4E131D]/[0.045] ring-1 ring-[#4E131D]/15 opacity-0 -z-10';
                grid.appendChild(glowPill);

                children.forEach(cell => {
                    cell.addEventListener('mouseenter', () => {
                        mAnimate(glowPill, {
                            opacity: 1,
                            transform: `translate3d(${cell.offsetLeft - 6}px, ${cell.offsetTop - 6}px, 0)`,
                            width: `${cell.offsetWidth + 12}px`,
                            height: `${cell.offsetHeight + 12}px`,
                        }, { duration: 0.32, easing: [0.22, 1, 0.36, 1] });
                    });
                });
                grid.addEventListener('mouseleave', () => mAnimate(glowPill, { opacity: 0 }, { duration: 0.2 }));
            });
        }

        // 4. EFEK KLIK LUXURY DI SEMUA HALAMAN + ANIMASI SIMPAN KE GALERI
        document.addEventListener('pointerdown', e => {
            const ripple = document.createElement('span');
            ripple.className = 'snaptic-click-ripple';
            ripple.style.left = `${e.clientX}px`;
            ripple.style.top = `${e.clientY}px`;
            document.body.appendChild(ripple);

            if (mAnimate) {
                mAnimate(ripple, { transform: ['scale(0.35)', 'scale(2.5)'], opacity: [0.88, 0] }, { duration: 0.48, easing: [0.22, 1, 0.36, 1] }).finished.then(() => ripple.remove());
            } else {
                setTimeout(() => ripple.remove(), 420);
            }

            const clickable = e.target.closest('a, button, summary, label[for]');
            if (clickable && mAnimate) {
                mAnimate(clickable, { transform: ['scale(1)', 'scale(0.95)', 'scale(1)'] }, { duration: 0.26, easing: [0.34, 1.56, 0.64, 1] });
                const labelTxt = (clickable.textContent || '').toLowerCase();
                if (labelTxt.includes('simpan') && (labelTxt.includes('galeri') || labelTxt.includes('hasil') || labelTxt.includes('foto') || clickable.id?.toLowerCase().includes('save'))) {
                    showLuxurySaveFeedback(mAnimate);
                }
            }
        }, { passive: true });
    }

    function showLuxurySaveFeedback(mAnimate) {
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
        if (mAnimate) {
            mAnimate(overlay, { opacity: [0, 1] }, { duration: 0.22 });
            mAnimate(overlay.firstElementChild, { transform: ['translate3d(0, 14px, 0) scale(0.94)', 'translate3d(0, 0, 0) scale(1)'] }, { duration: 0.34, easing: [0.22, 1, 0.36, 1] });
        }
        setTimeout(() => overlay.remove(), 4500);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bootMotion);
    else bootMotion();
})();