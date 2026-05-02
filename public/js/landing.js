/* ============================================================
   landing.js  –  EduTrack Landing Page Scripts
   ============================================================ */

(function () {
    'use strict';

    /* ── 1. NAVBAR SCROLL SHADOW ── */
    function initNavScroll() {
        const nav = document.querySelector('.site-nav');
        if (!nav) return;

        const onScroll = function () {
            if (window.scrollY > 20) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll(); // run once on load
    }

    /* ── 2. SCROLL-REVEAL for Feature Cards ── */
    function initScrollReveal() {
        const elements = document.querySelectorAll('.reveal');
        if (!elements.length) return;

        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry, i) {
                    if (entry.isIntersecting) {
                        // Stagger each card slightly
                        setTimeout(function () {
                            entry.target.classList.add('visible');
                        }, i * 80);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );

        elements.forEach(function (el) {
            observer.observe(el);
        });
    }

    /* ── 3. SMOOTH SCROLL for nav anchor links ── */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (!target) return;
                e.preventDefault();
                const offset = 80; // navbar height
                const top = target.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({ top: top, behavior: 'smooth' });
            });
        });
    }

    /* ── 4. MOCKUP ROW HOVER ANIMATION ── */
    function initMockupHover() {
        const rows = document.querySelectorAll('.mock-row');
        rows.forEach(function (row) {
            row.addEventListener('mouseenter', function () {
                this.style.transform = 'translateX(4px)';
                this.style.transition = 'transform 0.2s ease';
            });
            row.addEventListener('mouseleave', function () {
                this.style.transform = 'translateX(0)';
            });
        });
    }

    /* ── 5. COUNTER ANIMATION for Stats ── */
    function animateCounter(el, target, duration) {
        const start = 0;
        const startTime = performance.now();
        const isPercent = el.dataset.suffix === '%';
        const suffix = el.dataset.suffix || '';
        const prefix = el.dataset.prefix || '';

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(start + (target - start) * eased);
            el.textContent = prefix + current + suffix;
            if (progress < 1) requestAnimationFrame(update);
        }

        requestAnimationFrame(update);
    }

    function initCounters() {
        const statNums = document.querySelectorAll('.stat-num[data-count]');
        if (!statNums.length) return;

        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const target = parseInt(el.dataset.count, 10);
                        animateCounter(el, target, 1400);
                        observer.unobserve(el);
                    }
                });
            },
            { threshold: 0.5 }
        );

        statNums.forEach(function (el) { observer.observe(el); });
    }

    /* ── 6. ACTIVE NAV LINK on scroll ── */
    function initActiveNav() {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-links a[href^="#"]');
        if (!sections.length || !navLinks.length) return;

        window.addEventListener('scroll', function () {
            let current = '';
            sections.forEach(function (section) {
                if (window.scrollY >= section.offsetTop - 120) {
                    current = section.getAttribute('id');
                }
            });
            navLinks.forEach(function (link) {
                link.style.color = '';
                if (link.getAttribute('href') === '#' + current) {
                    link.style.color = 'var(--blue)';
                }
            });
        }, { passive: true });
    }

    /* ── INIT ALL ── */
    document.addEventListener('DOMContentLoaded', function () {
        initNavScroll();
        initScrollReveal();
        initSmoothScroll();
        initMockupHover();
        initCounters();
        initActiveNav();
    });

})();