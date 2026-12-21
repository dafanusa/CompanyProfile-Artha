import './bootstrap';
import Alpine from 'alpinejs';
import adminPhoto from './admin-photo';

window.Alpine = Alpine;
Alpine.data('adminPhoto', adminPhoto);
Alpine.start();

/**
 * Corporate EPC Motion System:
 * 1. Smooth top progress bar & subtle transition when switching menus/pages
 * 2. Above-the-fold Hero stagger on every page load
 * 3. Scroll-triggered reveal animations for section headers, content blocks & card grids
 * 4. Smooth scroll reading progress meter & KPI number count-up
 */
document.documentElement.classList.add('ab-motion-ready');

function initNavigationTransitions() {
    const progressBar = document.getElementById('ab-nav-progress');
    if (!progressBar) return;

    const resetNavState = () => {
        document.body.classList.remove('ab-navigating');
        progressBar.style.opacity = '0';
        progressBar.style.width = '0%';
    };

    // Ensure browser Back/Forward cache restore never keeps the page dimmed
    window.addEventListener('pageshow', resetNavState);

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link) return;

        // Ignore modifier clicks, external links, new tabs, downloads, or same-page hash anchors
        if (
            event.defaultPrevented ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }

        const rawHref = link.getAttribute('href') || '';
        if (
            !rawHref ||
            rawHref.startsWith('#') ||
            rawHref.startsWith('mailto:') ||
            rawHref.startsWith('tel:') ||
            rawHref.startsWith('javascript:')
        ) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.origin);
        } catch {
            return;
        }

        if (targetUrl.origin !== window.location.origin) return;
        if (
            targetUrl.pathname === window.location.pathname &&
            targetUrl.search === window.location.search &&
            targetUrl.hash
        ) {
            return;
        }

        document.querySelectorAll('video').forEach((vid) => {
            try {
                vid.pause();
            } catch {}
        });

        document.body.classList.add('ab-navigating');
        progressBar.style.opacity = '1';
        progressBar.style.width = '35%';
        requestAnimationFrame(() => {
            progressBar.style.width = '82%';
        });
    });
}

function initScrollMeter() {
    const meter = document.getElementById('ab-scroll-meter');
    if (!meter) return;

    let ticking = false;
    const update = () => {
        ticking = false;
        const doc = document.documentElement;
        const maxScroll = doc.scrollHeight - window.innerHeight;
        const pct = maxScroll > 0 ? Math.min(100, Math.max(0, (window.scrollY / maxScroll) * 100)) : 0;
        meter.style.width = `${pct.toFixed(1)}%`;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        },
        { passive: true }
    );
    update();
}

function initHeroAndScrollReveal() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) return;

    const main = document.querySelector('main');
    if (!main) return;

    // 1. Stagger Hero / Top Banner elements inside the first section of every page
    const firstSection = main.querySelector(':scope > section:first-of-type');
    if (firstSection) {
        const heroTargets = firstSection.querySelectorAll(
            'nav, h1, h1 + p, .inline-flex.items-center.gap-2.px-3\\.5, .mt-8.flex.flex-wrap, .grid > *'
        );
        let delay = 35;
        heroTargets.forEach((el) => {
            if (el.closest('[x-show], .fixed') || el.classList.contains('ab-hero-item')) return;
            el.classList.add('ab-hero-item');
            el.style.setProperty('--ab-delay', `${Math.min(delay, 360)}ms`);
            delay += 70;
        });
    }

    // 2. Collect section shells & individual cards for visible Enter + Exit scroll animations
    const sectionShells = new Set();
    const cardTargets = new Set();
    const sections = main.querySelectorAll(':scope > section:not(:first-of-type)');

    sections.forEach((section) => {
        // Animate each section's primary content container (keeps full-width section background solid, no harsh flashes)
        const innerShell = section.querySelector(':scope > .max-w-7xl, :scope > div:not([x-show]):not(.fixed):not(.pointer-events-none)');
        if (innerShell && !innerShell.closest('[x-show], .fixed') && innerShell.offsetHeight <= window.innerHeight * 1.35) {
            innerShell.classList.add('ab-section-shell');
            sectionShells.add(innerShell);
        }

        // Reveal grids' cards with smooth stagger
        const grids = section.querySelectorAll('.grid');
        grids.forEach((grid) => {
            if (grid.closest('[x-show], .fixed')) return;
            const children = Array.from(grid.children);
            children.forEach((child, idx) => {
                if (child.hasAttribute('x-show') || child.classList.contains('fixed')) return;
                child.classList.add('ab-reveal');
                child.style.setProperty('--ab-delay', `${Math.min(idx * 65, 280)}ms`);
                cardTargets.add(child);
            });
        });

        // Reveal stacked vertical items like FAQ accordion cards & contact rows
        const stackItems = section.querySelectorAll('#faq .lg\\:col-span-8 > div, .space-y-4 > a, .space-y-4 > div');
        stackItems.forEach((item, idx) => {
            if (item.closest('[x-show], .fixed') || item.hasAttribute('x-show')) return;
            if (item.classList.contains('ab-reveal') || item.parentElement?.closest('.ab-reveal')) return;
            item.classList.add('ab-reveal');
            item.style.setProperty('--ab-delay', `${Math.min(idx * 55, 220)}ms`);
            cardTargets.add(item);
        });

        // Reveal section headers / direct wrapper blocks & CTA banners not already containing grid children
        const wrappers = section.querySelectorAll(':scope > div > div, :scope > div > article, :scope > div > section');
        wrappers.forEach((el, idx) => {
            if (el.closest('[x-show], .fixed') || el.hasAttribute('x-show')) return;
            if (el.classList.contains('grid') || el.classList.contains('ab-section-shell') || el.querySelector('.ab-reveal')) return;
            if (el.parentElement?.closest('.ab-reveal')) return;
            el.classList.add('ab-reveal');
            el.style.setProperty('--ab-delay', `${Math.min(idx * 55, 180)}ms`);
            cardTargets.add(el);
        });
    });

    // Also smoothly reveal footer columns & footer shell
    const footerCols = document.querySelectorAll('footer .grid > div');
    footerCols.forEach((col, idx) => {
        col.classList.add('ab-reveal');
        col.style.setProperty('--ab-delay', `${idx * 65}ms`);
        cardTargets.add(col);
    });

    const handleIntersect = (entries) => {
        entries.forEach((entry) => {
            const el = entry.target;
            if (entry.isIntersecting) {
                el.classList.add('is-visible');
            } else {
                const rect = entry.boundingClientRect;
                const midViewport = window.innerHeight / 2;
                if (rect.top + rect.height / 2 < midViewport) {
                    el.dataset.revealDir = 'top';
                } else {
                    el.dataset.revealDir = 'bottom';
                }
                el.style.setProperty('--ab-delay', '0ms');
                el.classList.remove('is-visible');
            }
        });
    };

    if (sectionShells.size > 0) {
        const sectionObserver = new IntersectionObserver(handleIntersect, {
            threshold: 0.04,
            rootMargin: '-5% 0px -5% 0px',
        });
        sectionShells.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.95 && rect.bottom > window.innerHeight * 0.05) {
                requestAnimationFrame(() => el.classList.add('is-visible'));
            }
            sectionObserver.observe(el);
        });
    }

    if (cardTargets.size > 0) {
        const cardObserver = new IntersectionObserver(handleIntersect, {
            threshold: 0.03,
            rootMargin: '-4% 0px -4% 0px',
        });
        cardTargets.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.96 && rect.bottom > window.innerHeight * 0.04) {
                requestAnimationFrame(() => el.classList.add('is-visible'));
            }
            cardObserver.observe(el);
        });
    }
}

function initTouchAnimations() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) return;

    const main = document.querySelector('main');
    if (main) {
        const cards = main.querySelectorAll(
            'section article, section figure, #faq .lg\\:col-span-8 > div, #hubungi-kami .space-y-4 > a, main .grid > a, main .grid > button'
        );
        cards.forEach((card) => {
            if (card.closest('[x-show], .fixed') || card.querySelector('form, iframe')) return;
            card.classList.add('ab-touchable', 'ab-touch-card');
        });
    }

    const buttons = document.querySelectorAll(
        'header a, header button, footer a, main a.rounded-xl, main button.rounded-xl, main a.rounded-2xl, main button.rounded-2xl'
    );
    buttons.forEach((btn) => {
        if (btn.classList.contains('ab-touch-card')) return;
        btn.classList.add('ab-touchable', 'ab-touch-btn');
    });

    const triggerTouchPulse = (el) => {
        if (!el) return;
        el.classList.remove('ab-touched');
        void el.offsetWidth;
        el.classList.add('ab-touched');
        window.setTimeout(() => el.classList.remove('ab-touched'), 240);
    };

    document.addEventListener(
        'pointerdown',
        (e) => {
            const target = e.target.closest('.ab-touch-card, .ab-touch-btn');
            if (target) triggerTouchPulse(target);
        },
        { passive: true }
    );
}

function initKpiCounters() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) return;

    // Select KPI stat numeric labels like "10+", "45+", "500K+", "100%"
    const kpiNumbers = document.querySelectorAll('.kpi-counter-value');
    if (kpiNumbers.length === 0) return;

    const animateValue = (el) => {
        if (el.dataset.counted === '1') return;
        const raw = (el.textContent || '').trim();
        const match = raw.match(/^(\d+)(.*)$/);
        if (!match) return;

        el.dataset.counted = '1';
        const target = parseInt(match[1], 10);
        const suffix = match[2] || '';
        const duration = 1100;
        const start = performance.now();

        const step = (now) => {
            const elapsed = now - start;
            const progress = Math.min(1, elapsed / duration);
            // easeOutCubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(eased * target);
            el.textContent = `${current}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = raw;
            }
        };

        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateValue(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.3 }
    );

    kpiNumbers.forEach((el) => observer.observe(el));
}

function fallbackCareerPdf(viewer) {
    const status = viewer.querySelector('[role="status"]');
    if (!status) return;
    if (!navigator.pdfViewerEnabled) {
        status.textContent = status.dataset.error;
        return;
    }

    const frame = document.createElement('iframe');
    frame.title = viewer.getAttribute('aria-label');
    frame.src = viewer.dataset.careerPdf + '#view=FitH';
    frame.style.cssText = 'display:block;width:100%;height:65vh;border:0';
    viewer.replaceChildren(frame);
}

async function loadCareerPdf(viewer) {
    const timer = setTimeout(() => fallbackCareerPdf(viewer), 45000);
    try {
        const { showPdf } = await import('./career-pdf');
        await showPdf(viewer);
    } catch {
        fallbackCareerPdf(viewer);
    } finally {
        clearTimeout(timer);
    }
}

function initCareerPdfs() {
    const previews = document.querySelectorAll('[data-career-pdf]');
    if (!previews.length) return;
    if (!('IntersectionObserver' in window)) {
        previews.forEach(fallbackCareerPdf);
        return;
    }

    const observer = new IntersectionObserver(entries => {
        for (const { target, isIntersecting } of entries) {
            if (!isIntersecting) continue;
            observer.unobserve(target);
            loadCareerPdf(target);
        }
    }, { rootMargin: '400px' });
    previews.forEach(preview => observer.observe(preview));
}

document.addEventListener('DOMContentLoaded', () => {
    initCareerPdfs();
    initNavigationTransitions();
    initScrollMeter();
    initHeroAndScrollReveal();
    initTouchAnimations();
    initKpiCounters();
});
