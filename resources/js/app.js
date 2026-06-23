import './bootstrap';
import Alpine from 'alpinejs';

// Minimal Alpine.js for progressive enhancement only (mobile nav, dropdowns,
// modals, copy-to-clipboard). All critical operations work server-side.
window.Alpine = Alpine;

Alpine.start();

/*
 * Hero "gooey" image morphing (vanilla JS — CSP-safe; the app's strict
 * Content-Security-Policy forbids Alpine's eval-based inline expressions).
 *
 * Port of the gooey-text-morphing technique to full-frame photos: instead of
 * morphing transparent text glyphs through an alpha threshold, two stacked
 * <img> layers are cross-dissolved with a synchronised blur + opacity ramp,
 * driven by the same morph/cooldown timing loop. Auto-cycles, and the switcher
 * pills jump to any vehicle. Honours prefers-reduced-motion (snaps, no motion).
 */
function initHeroMorph() {
    const root = document.querySelector('[data-hero-morph]');
    if (!root) return;

    const img1 = root.querySelector('[data-hero-img="1"]');
    const img2 = root.querySelector('[data-hero-img="2"]');
    const dots = Array.from(root.querySelectorAll('[data-hero-dot]'));
    if (!img1 || !img2) return;

    let vehicles;
    try {
        vehicles = JSON.parse(root.dataset.heroVehicles || '[]');
    } catch (e) {
        return;
    }
    if (!vehicles.length) return;

    const morphTime = 2.5; // seconds — cross-dissolve between vehicles
    const cooldownTime = 10.0; // seconds each vehicle dwells before fading
    const maxBlur = 3; // subtle mid-transition softening only
    const len = vehicles.length;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let display = 0; // index fully visible during the dwell
    let target = null; // set by a pill click to jump out of sequence
    let morph = 0;
    let cooldown = cooldownTime;
    let time = performance.now();

    const setSrc = (el, i) => {
        if (el.dataset.i !== String(i)) {
            el.src = vehicles[i].img;
            el.dataset.i = String(i);
        }
    };
    const updateDots = (i) => {
        dots.forEach((d) => d.setAttribute('aria-current', String(Number(d.dataset.index) === i)));
    };

    const showDwell = () => {
        morph = 0;
        const front = Number(img1.dataset.i) === display ? img1 : img2;
        const back = front === img1 ? img2 : img1;
        front.style.filter = '';
        front.style.opacity = '1';
        back.style.filter = '';
        back.style.opacity = '0';
    };

    setSrc(img1, 0);
    setSrc(img2, 1 % len);
    showDwell();
    updateDots(0);

    dots.forEach((d) => {
        d.addEventListener('click', () => {
            const i = Number(d.dataset.index);
            if (i === display && target === null) return;
            if (reduce) {
                display = i;
                setSrc(img1, i);
                setSrc(img2, (i + 1) % len);
                showDwell();
                updateDots(i);
                return;
            }
            target = i;
            if (cooldown > 0.15) cooldown = 0.15; // begin the morph almost immediately
        });
    });

    if (reduce || len < 2) return; // static first frame; pills still swap

    const setMorph = (fraction) => {
        // Linear opacity crossfade; a tiny symmetric blur hump mid-transition
        // keeps edges soft without the obvious "gooey" smear.
        const blurAmount = maxBlur * Math.sin(fraction * Math.PI);
        const blur = blurAmount > 0.15 ? `blur(${blurAmount}px)` : '';
        img2.style.filter = blur;
        img2.style.opacity = `${fraction}`;
        img1.style.filter = blur;
        img1.style.opacity = `${1 - fraction}`;
    };
    const doCooldown = () => {
        showDwell();
    };
    const doMorph = () => {
        morph -= cooldown;
        cooldown = 0;
        let fraction = morph / morphTime;
        if (fraction > 1) {
            cooldown = cooldownTime;
            fraction = 1;
        }
        setMorph(fraction);
    };
    const animate = () => {
        requestAnimationFrame(animate);
        const now = performance.now();
        const shouldAdvance = cooldown > 0;
        const dt = (now - time) / 1000;
        time = now;
        cooldown -= dt;

        if (cooldown <= 0) {
            if (shouldAdvance) {
                const next = target !== null ? target : (display + 1) % len;
                target = null;
                // img1 = outgoing (current dwell image), img2 = incoming target.
                setSrc(img1, display);
                setSrc(img2, next);
                display = next; // visible once this morph completes
                updateDots(display);
            }
            doMorph();
        } else {
            doCooldown();
        }
    };
    requestAnimationFrame(animate);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeroMorph);
} else {
    initHeroMorph();
}

// Reveal-on-scroll: adds .is-visible to [data-reveal] elements as they enter the
// viewport. Honours prefers-reduced-motion (elements are shown immediately by CSS).
const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealEls = document.querySelectorAll('[data-reveal]');

if (prefersReduced || !('IntersectionObserver' in window)) {
    revealEls.forEach((el) => el.classList.add('is-visible'));
} else {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const delay = el.getAttribute('data-reveal-delay');
                    if (delay) el.style.transitionDelay = `${delay}ms`;
                    el.classList.add('is-visible');
                    observer.unobserve(el);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -8% 0px' },
    );
    revealEls.forEach((el) => observer.observe(el));
}

// Sticky header background + mobile brand layout; nav logo swap when hero logo scrolls away.
const header = document.querySelector('[data-site-header]');
if (header) {
    const scrollThreshold = 32;
    const onScroll = () => {
        const scrolled = window.scrollY > scrollThreshold;
        header.classList.toggle('is-scrolled', scrolled);
        document.body.classList.toggle('is-scrolled', scrolled);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initHeroBrandNavSwap() {
    const heroBrand = document.querySelector('[data-hero-brand]');
    if (!heroBrand) return;

    let observer;

    const bind = () => {
        const headerEl = document.querySelector('[data-site-header]');
        const top = headerEl ? Math.ceil(headerEl.getBoundingClientRect().height) : 68;

        if (observer) {
            observer.disconnect();
        }

        observer = new IntersectionObserver(([entry]) => {
            document.body.classList.toggle('hero-logo-passed', !entry.isIntersecting);
        }, {
            root: null,
            rootMargin: `-${top}px 0px 0px 0px`,
            threshold: 0,
        });

        observer.observe(heroBrand);
    };

    bind();
    window.addEventListener('resize', bind, { passive: true });
}

function initHeroCapCarousel() {
    const root = document.querySelector('[data-hero-cap-carousel]');
    if (!root) return;

    const viewport = root.querySelector('.hero-cap-carousel-viewport');
    const track = root.querySelector('.hero-cap-carousel-track');
    if (!viewport || !track) return;

    const mq = window.matchMedia('(min-width: 768px)');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let originals = Array.from(track.children);
    const total = originals.length;
    if (total < 2) return;

    let slides = [];
    let index = 1;
    let timer = null;
    let slideRatio = 0.5;
    let realCount = total;

    const build = () => {
        track.innerHTML = '';
        originals.forEach((node) => track.appendChild(node));

        const cloneFirst = originals[0].cloneNode(true);
        const cloneLast = originals[total - 1].cloneNode(true);
        cloneFirst.setAttribute('aria-hidden', 'true');
        cloneLast.setAttribute('aria-hidden', 'true');
        track.insertBefore(cloneLast, originals[0]);
        track.appendChild(cloneFirst);

        slides = Array.from(track.children);
        realCount = total;
        index = 1;
    };

    const setActive = () => {
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
    };

    const offsetFor = (i) => {
        const vw = viewport.offsetWidth;
        const slideWidth = vw * slideRatio;
        return (vw - slideWidth) / 2 - i * slideWidth;
    };

    const applyTransform = (animate = true) => {
        if (!animate) {
            track.style.transition = 'none';
        }
        track.style.transform = `translate3d(${offsetFor(index)}px, 0, 0)`;
        setActive();
        if (!animate) {
            requestAnimationFrame(() => {
                track.style.transition = '';
            });
        }
    };

    const goTo = (next, animate = true) => {
        index = next;
        applyTransform(animate);
    };

    const onTransitionEnd = (event) => {
        if (event.target !== track || event.propertyName !== 'transform') return;

        if (index === 0) {
            goTo(realCount, false);
        } else if (index === realCount + 1) {
            goTo(1, false);
        }
    };

    const tick = () => goTo(index + 1);

    const stop = () => {
        if (timer !== null) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    const start = () => {
        stop();
        build();
        applyTransform(false);

        if (mq.matches || reduce) return;

        timer = window.setInterval(tick, 5500);
    };

    track.addEventListener('transitionend', onTransitionEnd);
    mq.addEventListener('change', start);
    window.addEventListener('resize', () => applyTransform(false), { passive: true });
    start();
}

// ============================================================
// MOBILE NAV — vanilla JS (CSP-safe; replaces Alpine @click)
// ============================================================
function initMobileNav() {
    const root = document.querySelector('[data-mobile-nav-root]');
    if (!root) return;
    const toggle = root.querySelector('[data-mobile-nav-toggle]');
    const nav = document.getElementById('mobile-nav');
    if (!toggle || !nav) return;

    const open = () => {
        root.classList.add('nav-open');
        nav.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
    };
    const close = () => {
        root.classList.remove('nav-open');
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => root.classList.contains('nav-open') ? close() : open());
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', close));
    document.addEventListener('click', (e) => { if (!root.contains(e.target)) close(); }, { passive: true });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
}

// ============================================================
// ANIMATED NUMBER COUNTERS
// ============================================================
function initCounters() {
    const els = document.querySelectorAll('[data-counter]');
    if (!els.length) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            const el = entry.target;
            const rawNum = parseFloat(el.dataset.counter);
            const target = el.dataset.counterTarget || String(rawNum);
            if (reduce || isNaN(rawNum)) { el.textContent = target; return; }
            const duration = 1800;
            const start = performance.now();
            const hasSuffix = target.endsWith('+');
            const hasComma = target.includes(',');
            const update = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(rawNum * eased);
                el.textContent = (hasComma ? current.toLocaleString() : current) + (hasSuffix ? '+' : '');
                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    el.textContent = target;
                    el.classList.add('counter-popped');
                    el.addEventListener('animationend', () => el.classList.remove('counter-popped'), { once: true });
                }
            };
            requestAnimationFrame(update);
        });
    }, { threshold: 0.5 });

    els.forEach(el => observer.observe(el));
}

// ============================================================
// AMBIENT GOLD PARTICLES IN HERO
// ============================================================
function initHeroParticles() {
    const hero = document.querySelector('[data-hero-morph]');
    if (!hero) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const container = document.createElement('div');
    container.className = 'hero-particles';
    container.setAttribute('aria-hidden', 'true');
    const count = window.innerWidth < 768 ? 7 : 16;
    for (let i = 0; i < count; i++) {
        const p = document.createElement('div');
        p.className = 'hero-particle';
        const size = Math.random() * 2.5 + 0.5;
        p.style.cssText = `width:${size}px;height:${size}px;left:${Math.random()*100}%;top:${35+Math.random()*55}%;animation-duration:${5+Math.random()*7}s;animation-delay:${Math.random()*9}s;`;
        container.appendChild(p);
    }
    hero.insertBefore(container, hero.firstChild);
}

// ============================================================
// PROCESS STEP CONNECTOR LINES
// ============================================================
function initProcessLines() {
    const connectors = document.querySelectorAll('.process-connector');
    if (!connectors.length) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        connectors.forEach(c => c.classList.add('is-animated'));
        return;
    }
    const ol = connectors[0]?.closest('ol');
    if (!ol) return;
    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        connectors.forEach((c, i) => setTimeout(() => c.classList.add('is-animated'), i * 500 + 300));
    }, { threshold: 0.25 });
    observer.observe(ol);
}

// ============================================================
// SCROLL PROGRESS BAR
// ============================================================
function initScrollProgress() {
    const bar = document.getElementById('scroll-progress');
    if (!bar) return;
    const update = () => {
        const total = document.documentElement.scrollHeight - window.innerHeight;
        bar.style.width = total > 0 ? `${(window.scrollY / total) * 100}%` : '0%';
    };
    window.addEventListener('scroll', update, { passive: true });
    update();
}

// ============================================================
// STICKY MOBILE BOOK BUTTON
// (hides when the hero's own Book button is in view)
// ============================================================
function initStickyBookBtn() {
    const btn = document.querySelector('.sticky-book-btn');
    if (!btn) return;
    const heroCta = document.querySelector('[data-hero-morph]');
    if (!heroCta) return;
    const observer = new IntersectionObserver(([entry]) => {
        btn.classList.toggle('hide', entry.isIntersecting);
    }, { threshold: 0.1 });
    observer.observe(heroCta);
}

// ============================================================
// CONTACT PAGE: copy address button (replaces Alpine @click)
// ============================================================
function initCopyAddress() {
    document.querySelectorAll('[data-copy-address]').forEach(btn => {
        btn.addEventListener('click', async () => {
            const addr = document.getElementById('business-address');
            if (!addr) return;
            try {
                await navigator.clipboard.writeText(addr.innerText);
                const label = btn.querySelector('.copy-btn-label');
                if (label) {
                    label.textContent = 'Copied!';
                    setTimeout(() => { label.textContent = 'Copy address'; }, 2200);
                }
            } catch (_) {}
        });
    });
}

initMobileNav();
initHeroBrandNavSwap();
initHeroCapCarousel();
initCounters();
initHeroParticles();
initProcessLines();
initScrollProgress();
initStickyBookBtn();
initCopyAddress();
