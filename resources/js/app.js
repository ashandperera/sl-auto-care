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

// Sticky header + homepage brand swap (hero logo ↔ nav logo/text).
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
