/**
 * main.js — Core UI Interactions
 * Premium Dental Clinic
 */
(function() {
    'use strict';

    // ── DOM Ready ─────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', () => {

        initPreloader();
        initAOS();
        initNavbar();
        initHamburger();
        initScrollTop();
        initComparisonSlider();
        initAppointmentForm();
        initContactForm();
        initNewsletter();
        initTypewriter();
        initHeroParticles();
        initCursorFollower();
        initTabButtons();
        initDropdowns();

    });

    // ── Preloader ─────────────────────────────────────────
    function initPreloader() {
        const preloader = document.getElementById('preloader');
        if (!preloader) return;

        const hidePreloader = () => {
            preloader.classList.add('hide');
            document.body.style.overflow = '';
        };

        window.addEventListener('load', () => {
            setTimeout(hidePreloader, 800);
        });

        // Safety fallback after 5 seconds
        setTimeout(hidePreloader, 5000);

        document.body.style.overflow = 'hidden';
    }

    // ── AOS ───────────────────────────────────────────────
    function initAOS() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true,
                offset: 60,
                delay: 0,
            });
        }
    }

    // ── Navbar ────────────────────────────────────────────
    function initNavbar() {
        const navbar = document.getElementById('navbar');
        if (!navbar) return;
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }, { passive: true });
    }

    // ── Hamburger ─────────────────────────────────────────
    function initHamburger() {
        const hamburger = document.getElementById('hamburger');
        const navMenu   = document.getElementById('navMenu');
        if (!hamburger || !navMenu) return;

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('open');
            navMenu.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });

        // Close on nav link click
        navMenu.querySelectorAll('.nav-link:not(.dropdown-trigger)').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('open');
                navMenu.classList.remove('active');
                document.body.classList.remove('menu-open');
            });
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!navbar.contains(e.target) && navMenu.classList.contains('active')) {
                hamburger.classList.remove('open');
                navMenu.classList.remove('active');
                document.body.classList.remove('menu-open');
            }
        });
    }

    // ── Mobile dropdowns ──────────────────────────────────
    function initDropdowns() {
        const dropdowns = document.querySelectorAll('.nav-dropdown');
        dropdowns.forEach(dd => {
            const link = dd.querySelector('.nav-link');
            link.addEventListener('click', (e) => {
                if (window.innerWidth < 992) {
                    e.preventDefault();
                    dd.classList.toggle('open');
                }
            });
        });
    }

    // ── Scroll Top ────────────────────────────────────────
    function initScrollTop() {
        const btn = document.getElementById('scrollTop');
        if (!btn) return;

        window.addEventListener('scroll', () => {
            btn.classList.toggle('show', window.scrollY > 400);
        }, { passive: true });

        btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ── Before/After Comparison Slider ───────────────────
    function initComparisonSlider() {
        const slider    = document.getElementById('comparisonSlider');
        const container = document.getElementById('comparisonContainer');
        const handle    = document.getElementById('comparisonHandle');
        const afterDiv  = container?.querySelector('.comparison-after');

        if (!slider || !afterDiv) return;

        function updateClip(val) {
            const pct = val + '%';
            afterDiv.style.clipPath = `inset(0 ${100 - val}% 0 0)`;
            if (handle) handle.style.left = pct;
        }

        slider.addEventListener('input', () => updateClip(slider.value));
        updateClip(50);

        // Touch support
        let dragging = false;
        container.addEventListener('mousedown', () => dragging = true);
        window.addEventListener('mouseup',   () => dragging = false);
        container.addEventListener('mousemove', (e) => {
            if (!dragging) return;
            const rect = container.getBoundingClientRect();
            const x    = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
            const val  = (x / rect.width) * 100;
            slider.value = val;
            updateClip(val);
        });
    }

    // ── Appointment Form ──────────────────────────────────
    function initAppointmentForm() {
        const form = document.getElementById('appointmentForm');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!validateForm(form)) return;

            const btn = form.querySelector('[type="submit"]');
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                const data = new FormData(form);
                const resp = await fetch('api/randevu.php', {
                    method: 'POST',
                    body: data,
                });
                const result = await resp.json();

                if (result.success) {
                    form.querySelector('.form-success')?.style.setProperty('display', 'block');
                    form.querySelectorAll('.form-group, button[type="submit"]').forEach(el => el.style.display = 'none');
                    showToast('Randevunuz başarıyla oluşturuldu!', 'success');
                } else {
                    showToast(result.message || 'Bir hata oluştu.', 'error');
                }
            } catch {
                showToast('Sunucu bağlantısı kurulamadı.', 'error');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        });
    }

    // ── Contact Form ──────────────────────────────────────
    function initContactForm() {
        const form = document.getElementById('contactForm');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!validateForm(form)) return;

            const btn = form.querySelector('[type="submit"]');
            btn.classList.add('loading');
            btn.disabled = true;

            try {
                const resp   = await fetch('api/iletisim.php', { method:'POST', body: new FormData(form) });
                const result = await resp.json();
                if (result.success) {
                    showToast('Mesajınız gönderildi. En kısa sürede dönüş yapacağız.', 'success');
                    form.reset();
                } else {
                    showToast(result.message || 'Gönderim başarısız.', 'error');
                }
            } catch {
                showToast('Sunucu bağlantısı kurulamadı.', 'error');
            } finally {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        });
    }

    // ── Newsletter ────────────────────────────────────────
    function initNewsletter() {
        document.querySelectorAll('.newsletter-form').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const email = form.querySelector('input[type="email"]').value;
                if (!email) return;

                try {
                    const fd = new FormData();
                    fd.append('email', email);
                    const resp = await fetch('api/newsletter.php', { method:'POST', body: fd });
                    const res  = await resp.json();
                    showToast(res.message || 'Aboneliğiniz alındı!', res.success ? 'success' : 'warning');
                    if (res.success) form.reset();
                } catch {
                    showToast('Bir hata oluştu.', 'error');
                }
            });
        });
    }

    // ── Form Validation ───────────────────────────────────
    function validateForm(form) {
        let valid = true;
        form.querySelectorAll('[required]').forEach(field => {
            const error = field.closest('.form-group')?.querySelector('.form-error');
            field.classList.remove('error');
            if (error) error.textContent = '';

            if (!field.value.trim()) {
                valid = false;
                field.classList.add('error');
                if (error) error.textContent = 'Bu alan zorunludur.';
            } else if (field.type === 'email' && !isValidEmail(field.value)) {
                valid = false;
                field.classList.add('error');
                if (error) error.textContent = 'Geçerli bir e-posta girin.';
            } else if (field.type === 'tel' && !isValidPhone(field.value)) {
                valid = false;
                field.classList.add('error');
                if (error) error.textContent = 'Geçerli bir telefon numarası girin.';
            }
        });
        if (!valid) {
            const first = form.querySelector('.error');
            if (first) first.focus();
        }
        return valid;
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function isValidPhone(phone) {
        return /^[\d\s\+\-\(\)]{10,20}$/.test(phone);
    }

    // ── Toast Notification ────────────────────────────────
    function showToast(message, type = 'success') {
        const icons = { success: 'check-circle', error: 'times-circle', warning: 'exclamation-circle' };
        const existing = document.querySelector('.toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `<i class="fas fa-${icons[type] || 'info-circle'}"></i><span>${message}</span>`;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('hiding');
            setTimeout(() => toast.remove(), 350);
        }, 4000);
    }

    // ── Typewriter ────────────────────────────────────────
    function initTypewriter() {
        const el = document.getElementById('typewriter');
        if (!el) return;

        const words = ['Mimarları', 'Sağlık Merkezi', 'Uzmanları', 'Ekibi'];
        let wi = 0, ci = 0, deleting = false;

        function type() {
            const word = words[wi];
            el.textContent = deleting ? word.slice(0, ci--) : word.slice(0, ci++);

            if (!deleting && ci === word.length + 1) {
                deleting = true;
                setTimeout(type, 1800);
                return;
            }
            if (deleting && ci < 0) {
                deleting = false;
                wi = (wi + 1) % words.length;
                ci = 0;
                setTimeout(type, 300);
                return;
            }
            setTimeout(type, deleting ? 60 : 100);
        }
        setTimeout(type, 1200);
    }

    // ── Hero Particles ────────────────────────────────────
    function initHeroParticles() {
        const container = document.getElementById('heroParticles');
        if (!container) return;

        const count = 28;
        for (let i = 0; i < count; i++) {
            const dot = document.createElement('div');
            dot.className = 'particle';
            const size  = Math.random() * 5 + 2;
            const left  = Math.random() * 100;
            const delay = Math.random() * 12;
            const dur   = Math.random() * 14 + 10;
            const hue   = Math.random() > 0.5 ? '190' : '260';

            Object.assign(dot.style, {
                width:  size + 'px',
                height: size + 'px',
                left:   left + '%',
                bottom: '-20px',
                background: `hsl(${hue}, 100%, 65%)`,
                animationDuration:  dur + 's',
                animationDelay:     delay + 's',
                opacity: '0',
            });
            container.appendChild(dot);
        }
    }

    // ── Custom cursor (desktop only) ──────────────────────
    function initCursorFollower() {
        if (window.matchMedia('(pointer: coarse)').matches) return;
        const cursor = document.createElement('div');
        cursor.className = 'cursor-follower';
        document.body.appendChild(cursor);

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top  = e.clientY + 'px';
        });

        document.querySelectorAll('a, button, .service-card, .feature-card').forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('expanded'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('expanded'));
        });
    }

    // ── Tab buttons ───────────────────────────────────────
    function initTabButtons() {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const caseType = btn.getAttribute('data-case');
                const container = document.getElementById('comparisonContainer');
                const beforeImg = container?.querySelector('.comparison-before img');
                const afterImg  = container?.querySelector('.comparison-after img');

                if (!caseType || !beforeImg || !afterImg) return;

                // Update active state
                btn.closest('.comparison-tabs')?.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Animate change
                gsap.to([beforeImg, afterImg], {
                    opacity: 0,
                    duration: 0.3,
                    onComplete: () => {
                        beforeImg.src = `assets/images/treatments/${caseType}-before.png`;
                        afterImg.src  = `assets/images/treatments/${caseType}-after.png`;
                        
                        beforeImg.onload = () => {
                            gsap.to([beforeImg, afterImg], { opacity: 1, duration: 0.3 });
                        };
                    }
                });
            });
        });
    }

    // ── Input ripple effect ───────────────────────────────
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            ripple.style.cssText = `
                width:${size}px; height:${size}px;
                left:${e.clientX - rect.left - size/2}px;
                top:${e.clientY - rect.top - size/2}px;
            `;
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });

    // ── Expose showToast globally ─────────────────────────
    window.showToast = function(message, type) {
        const icons = { success: 'check-circle', error: 'times-circle', warning: 'exclamation-circle' };
        const existing = document.querySelector('.toast');
        if (existing) existing.remove();
        const toast = document.createElement('div');
        toast.className = `toast toast-${type || 'success'}`;
        toast.innerHTML = `<i class="fas fa-${icons[type] || 'info-circle'}"></i><span>${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('hiding');
            setTimeout(() => toast.remove(), 350);
        }, 4000);
    };

})();
