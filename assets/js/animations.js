/**
 * animations.js — GSAP + ScrollTrigger Animations
 * Premium Dental Clinic
 */
(function() {
    'use strict';

    if (typeof gsap === 'undefined') return;

    // Register ScrollTrigger plugin
    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // ── Wait for DOM ready ────────────────────────────────
    document.addEventListener('DOMContentLoaded', () => {

        // ── Hero entrance ─────────────────────────────────
        const heroTl = gsap.timeline({ delay: 0.5 });
        heroTl
            .from('.hero-tag',      { opacity:0, y:30, duration:0.7, ease:'power3.out' })
            .from('.hero-title',    { opacity:0, y:40, duration:0.9, ease:'power3.out' }, '-=0.4')
            .from('.hero-subtitle', { opacity:0, y:30, duration:0.7, ease:'power3.out' }, '-=0.5')
            .from('.hero-buttons',  { opacity:0, y:24, duration:0.6, ease:'power3.out' }, '-=0.4')
            .from('.hero-stats',    { opacity:0, y:24, duration:0.7, ease:'power3.out' }, '-=0.3');

        // ── Navbar on scroll ──────────────────────────────
        const navbar = document.getElementById('navbar');
        if (navbar) {
            ScrollTrigger.create({
                start: 'top -60',
                onUpdate: (self) => {
                    navbar.classList.toggle('scrolled', self.scroll() > 60);
                }
            });
        }

        // ── Counter animation ─────────────────────────────
        const counters = document.querySelectorAll('.stat-number[data-count]');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            ScrollTrigger.create({
                trigger: counter,
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    const obj = { val: 0 };
                    gsap.to(obj, {
                        val: target,
                        duration: 2.2,
                        ease: 'power2.out',
                        onUpdate: () => {
                            counter.textContent = Math.round(obj.val).toLocaleString('tr-TR');
                        }
                    });
                }
            });
        });

        // ── Service cards stagger ─────────────────────────
        const serviceCards = gsap.utils.toArray('.service-card');
        if (serviceCards.length) {
            gsap.from(serviceCards, {
                scrollTrigger: {
                    trigger: '.services-grid',
                    start: 'top 78%',
                    once: true,
                },
                opacity: 0,
                y: 48,
                stagger: 0.12,
                duration: 0.8,
                ease: 'power3.out',
                clearProps: 'all',
            });
        }

        // ── Feature cards ─────────────────────────────────
        const featureCards = gsap.utils.toArray('.feature-card');
        if (featureCards.length) {
            gsap.from(featureCards, {
                scrollTrigger: {
                    trigger: '.features-grid',
                    start: 'top 78%',
                    once: true,
                },
                opacity: 0,
                scale: 0.85,
                stagger: 0.1,
                duration: 0.6,
                ease: 'back.out(1.5)',
                clearProps: 'all',
            });
        }

        // ── Section headers ───────────────────────────────
        const sectionHeaders = gsap.utils.toArray('.section-header');
        sectionHeaders.forEach(header => {
            gsap.from(header.children, {
                scrollTrigger: {
                    trigger: header,
                    start: 'top 82%',
                    once: true,
                },
                opacity: 0,
                y: 32,
                stagger: 0.12,
                duration: 0.7,
                ease: 'power3.out',
                clearProps: 'all',
            });
        });

        // ── Team cards ────────────────────────────────────
        const teamCards = gsap.utils.toArray('.team-card');
        if (teamCards.length) {
            gsap.from(teamCards, {
                scrollTrigger: {
                    trigger: '.team-grid',
                    start: 'top 78%',
                    once: true,
                },
                opacity: 0,
                y: 40,
                stagger: 0.1,
                duration: 0.7,
                ease: 'power3.out',
                clearProps: 'all',
            });
        }

        // ── Blog cards ────────────────────────────────────
        const blogCards = gsap.utils.toArray('.blog-card');
        if (blogCards.length) {
            gsap.from(blogCards, {
                scrollTrigger: {
                    trigger: '.blog-grid',
                    start: 'top 80%',
                    once: true,
                },
                opacity: 0,
                x: -30,
                stagger: 0.15,
                duration: 0.7,
                ease: 'power3.out',
                clearProps: 'all',
            });
        }

        // ── Appointment section ───────────────────────────
        const apptInfo = document.querySelector('.appointment-info');
        const apptForm = document.querySelector('.appointment-form-card');
        if (apptInfo && apptForm) {
            const apptTl = gsap.timeline({
                scrollTrigger: {
                    trigger: '.appointment-wrapper',
                    start: 'top 75%',
                    once: true,
                }
            });
            apptTl
                .from(apptInfo, { opacity:0, x:-50, duration:0.9, ease:'power3.out' })
                .from(apptForm, { opacity:0, x:50,  duration:0.9, ease:'power3.out' }, '-=0.6');
        }

        // ── Comparison slider ─────────────────────────────
        const comparisonSection = document.querySelector('.comparison-wrapper');
        if (comparisonSection) {
            gsap.from(comparisonSection, {
                scrollTrigger: {
                    trigger: comparisonSection,
                    start: 'top 80%',
                    once: true,
                },
                opacity: 0,
                scale: 0.95,
                duration: 0.9,
                ease: 'power3.out',
                clearProps: 'all',
            });
        }

        // ── Horizontal parallax on scroll ─────────────────
        const heroContent = document.querySelector('.hero-content');
        if (heroContent) {
            gsap.to(heroContent, {
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1,
                },
                y: 80,
                opacity: 0,
            });
        }

        // ── CTA Banner ────────────────────────────────────
        const ctaBanner = document.querySelector('.cta-banner-content');
        if (ctaBanner) {
            gsap.from(ctaBanner.children, {
                scrollTrigger: {
                    trigger: ctaBanner,
                    start: 'top 80%',
                    once: true,
                },
                opacity: 0,
                y: 36,
                stagger: 0.15,
                duration: 0.8,
                ease: 'power3.out',
                clearProps: 'all',
            });
        }

        // ── Footer animation ──────────────────────────────
        const footerCols = gsap.utils.toArray('.footer-brand, .footer-col');
        if (footerCols.length) {
            gsap.from(footerCols, {
                scrollTrigger: {
                    trigger: '.footer-main',
                    start: 'top 85%',
                    once: true,
                },
                opacity: 0,
                y: 32,
                stagger: 0.1,
                duration: 0.7,
                ease: 'power3.out',
                clearProps: 'all',
            });
        }

        // ── Card 3D tilt effect ───────────────────────────
        const tiltCards = document.querySelectorAll('.service-card, .feature-card');
        tiltCards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect  = card.getBoundingClientRect();
                const mx    = e.clientX - rect.left;
                const my    = e.clientY - rect.top;
                const px    = (mx / rect.width  - 0.5) * 18;
                const py    = (my / rect.height - 0.5) * -18;

                gsap.to(card, {
                    rotationY: px,
                    rotationX: py,
                    transformPerspective: 900,
                    ease: 'power1.out',
                    duration: 0.35,
                });
            });
            card.addEventListener('mouseleave', () => {
                gsap.to(card, {
                    rotationY: 0,
                    rotationX: 0,
                    duration: 0.6,
                    ease: 'elastic.out(1, 0.5)',
                });
            });
        });

        // ── Smooth scroll for anchor links ────────────────
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', (e) => {
                const target = document.querySelector(anchor.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    gsap.to(window, {
                        scrollTo: { y: target, offsetY: 80 },
                        duration: 1,
                        ease: 'power3.inOut',
                    });
                }
            });
        });

        // ── Testimonials swiper ───────────────────────────
        if (typeof Swiper !== 'undefined') {
            new Swiper('.testimonials-swiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: true,
                autoplay: { delay: 5000, disableOnInteraction: false },
                pagination: { el: '.swiper-pagination', clickable: true },
                breakpoints: {
                    640:  { slidesPerView: 2 },
                    1024: { slidesPerView: 3 },
                }
            });
        }

    });

})();
