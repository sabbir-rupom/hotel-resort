/**
 * Modern IntersectionObserver scroll reveal engine.
 * Supports `[data-reveal]` choreography (up, down, left, right, zoom, pop)
 * with stagger delays, plus backwards compatibility for `.wow` elements.
 */
export function initScrollReveal() {
    const revealEls = document.querySelectorAll('[data-reveal]');
    const wowEls = document.querySelectorAll('.wow');
    const prefersReduced =
        typeof window.matchMedia === 'function' &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReduced || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
        wowEls.forEach((el) => {
            el.style.visibility = 'visible';
            el.classList.add('animate__animated');
        });
        return;
    }

    if (revealEls.length) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    const el = entry.target;
                    const delay = el.getAttribute('data-reveal-delay');
                    const duration = el.getAttribute('data-reveal-duration');
                    if (delay) {
                        el.style.transitionDelay = `${parseInt(delay, 10)}ms`;
                    }
                    if (duration) {
                        el.style.transitionDuration = `${parseInt(duration, 10)}ms`;
                    }
                    el.classList.add('is-revealed');
                    revealObserver.unobserve(el);
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -48px 0px',
            }
        );

        revealEls.forEach((el) => revealObserver.observe(el));
    }

    if (wowEls.length) {
        const wowObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    const el = entry.target;
                    const delay = el.getAttribute('data-wow-delay');
                    const duration = el.getAttribute('data-wow-duration');
                    if (delay) {
                        el.style.animationDelay = delay;
                    }
                    if (duration) {
                        el.style.animationDuration = duration;
                    }
                    el.style.visibility = 'visible';
                    el.classList.add('animated', 'animate__animated');
                    wowObserver.unobserve(el);
                });
            },
            { threshold: 0.1 }
        );

        wowEls.forEach((el) => wowObserver.observe(el));
    }
}
