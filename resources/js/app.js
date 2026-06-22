import './bootstrap';
import Alpine from 'alpinejs';

// Minimal Alpine.js for progressive enhancement only (mobile nav, dropdowns,
// modals, copy-to-clipboard). All critical operations work server-side.
window.Alpine = Alpine;
Alpine.start();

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

// Shrink/blur the sticky header once the page is scrolled.
const header = document.querySelector('[data-site-header]');
if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}
