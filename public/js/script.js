/**
 * Portfolio Script — Firman Dwi Nugraha 2026
 * Animations | Interactions | Scroll Effects
 */

(function () {
    'use strict';

    /* ══════════════════════════════════════════
       LOADING SCREEN
    ══════════════════════════════════════════ */
    function initLoadingScreen() {
        const screen   = document.getElementById('loadingScreen');
        const progress = document.getElementById('loadingProgress');
        if (!screen || !progress) return;

        let pct = 0;
        const messages = ['Initializing...', 'Loading assets...', 'Building scene...', 'Almost ready...'];
        const textEl = screen.querySelector('.loading-text');
        let msgIdx = 0;

        const interval = setInterval(() => {
            pct += Math.random() * 18 + 5;
            if (pct >= 100) pct = 100;

            progress.style.width = pct + '%';
            if (textEl && msgIdx < messages.length - 1 && pct > (msgIdx + 1) * 25) {
                msgIdx++;
                textEl.textContent = messages[msgIdx];
            }

            if (pct >= 100) {
                clearInterval(interval);
                setTimeout(() => screen.classList.add('hidden'), 400);
            }
        }, 120);
    }

    /* ══════════════════════════════════════════
       NAVBAR
    ══════════════════════════════════════════ */
    function initNavbar() {
        const navbar    = document.getElementById('navbar');
        const toggle    = document.getElementById('navToggle');
        const menu      = document.getElementById('navMenu');
        const navLinks  = document.querySelectorAll('.nav-link');
        if (!navbar) return;

        /* Scroll class */
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }, { passive: true });

        /* Mobile toggle */
        if (toggle && menu) {
            /* Create overlay for mobile nav */
            const overlay = document.createElement('div');
            overlay.className = 'nav-overlay';
            document.body.appendChild(overlay);

            function openMenu() {
                toggle.classList.add('open');
                menu.classList.add('open');
                overlay.classList.add('visible');
                document.body.style.overflow = 'hidden';
            }
            function closeMenu() {
                toggle.classList.remove('open');
                menu.classList.remove('open');
                overlay.classList.remove('visible');
                document.body.style.overflow = '';
            }

            toggle.addEventListener('click', () => {
                menu.classList.contains('open') ? closeMenu() : openMenu();
            });

            /* Close on overlay click */
            overlay.addEventListener('click', closeMenu);

            /* Close on link click */
            navLinks.forEach(link => {
                link.addEventListener('click', closeMenu);
            });

            /* Close on outside click */
            document.addEventListener('click', (e) => {
                if (!navbar.contains(e.target)) closeMenu();
            });
        }

        /* Active section highlighting */
        const sections = document.querySelectorAll('section[id]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.id;
                    navLinks.forEach(link => {
                        link.classList.toggle('active', link.dataset.section === id);
                    });
                }
            });
        }, { threshold: 0.4 });

        sections.forEach(s => observer.observe(s));
    }

    /* ══════════════════════════════════════════
       TYPING ANIMATION
    ══════════════════════════════════════════ */
    function initTypingAnimation() {
        const el = document.getElementById('typingText');
        if (!el) return;

        const phrases = [
            'Web Developer',
            'Laravel Enthusiast',
            'UI/UX Creator',
            'Full-Stack Builder',
            'Tech Explorer',
            'Problem Solver',
        ];
        let phraseIdx = 0;
        let charIdx   = 0;
        let isDeleting = false;
        let timeout;

        function type() {
            const current = phrases[phraseIdx];
            if (isDeleting) {
                el.textContent = current.substring(0, charIdx - 1);
                charIdx--;
            } else {
                el.textContent = current.substring(0, charIdx + 1);
                charIdx++;
            }

            let delay = isDeleting ? 60 : 100;

            if (!isDeleting && charIdx === current.length) {
                delay = 2000;
                isDeleting = true;
            } else if (isDeleting && charIdx === 0) {
                isDeleting = false;
                phraseIdx = (phraseIdx + 1) % phrases.length;
                delay = 400;
            }

            timeout = setTimeout(type, delay);
        }

        setTimeout(type, 800);
        return () => clearTimeout(timeout);
    }

    /* ══════════════════════════════════════════
       COUNTER ANIMATION
    ══════════════════════════════════════════ */
    function initCounters() {
        const counters = document.querySelectorAll('.stat-number[data-count]');
        if (!counters.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.count, 10);
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 40));
                const interval = setInterval(() => {
                    current = Math.min(current + step, target);
                    el.textContent = current;
                    if (current >= target) clearInterval(interval);
                }, 40);
                observer.unobserve(el);
            });
        }, { threshold: 0.5 });

        counters.forEach(c => observer.observe(c));
    }

    /* ══════════════════════════════════════════
       SKILL BARS ANIMATION
    ══════════════════════════════════════════ */
    function initSkillBars() {
        const bars = document.querySelectorAll('.skill-progress');
        if (!bars.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const bar = entry.target;
                setTimeout(() => {
                    bar.style.width = bar.style.getPropertyValue('--progress') || '0%';
                }, 200);
                observer.unobserve(bar);
            });
        }, { threshold: 0.3 });

        bars.forEach(b => {
            b.style.width = '0%';
            observer.observe(b);
        });
    }

    /* ══════════════════════════════════════════
       SKILL TABS
    ══════════════════════════════════════════ */
    function initSkillTabs() {
        const tabs  = document.querySelectorAll('.skill-tab');
        const cards = document.querySelectorAll('.skill-card');
        if (!tabs.length || !cards.length) return;

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const category = tab.dataset.tab;
                cards.forEach(card => {
                    const show = category === 'all' || card.dataset.category === category;
                    card.classList.toggle('hidden', !show);
                    if (show) {
                        card.style.animation = 'fadeInUp 0.4s ease both';
                        setTimeout(() => card.style.animation = '', 500);
                    }
                });
            });
        });
    }

    /* ══════════════════════════════════════════
       PROJECT FILTERS
    ══════════════════════════════════════════ */
    function initProjectFilters() {
        const btns   = document.querySelectorAll('.filter-btn');
        const cards  = document.querySelectorAll('.project-card');
        if (!btns.length || !cards.length) return;

        btns.forEach(btn => {
            btn.addEventListener('click', () => {
                btns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.dataset.filter;
                let delay = 0;

                cards.forEach(card => {
                    const show = filter === 'all' || card.dataset.category === filter;
                    if (show) {
                        card.classList.remove('hidden');
                        card.style.animation = '';
                        card.style.animationDelay = delay + 'ms';
                        delay += 60;
                        requestAnimationFrame(() => {
                            card.style.animation = 'fadeInUp 0.4s ease both';
                        });
                    } else {
                        card.classList.add('hidden');
                    }
                });
            });
        });
    }

    /* ══════════════════════════════════════════
       PROJECT CARD 3D TILT EFFECT
    ══════════════════════════════════════════ */
    function initCardTilt() {
        const cards = document.querySelectorAll('.project-card');
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width  / 2;
                const centerY = rect.height / 2;
                const rotX = ((y - centerY) / centerY) * -5;
                const rotY = ((x - centerX) / centerX) *  5;

                card.style.transform = `perspective(1000px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-6px)`;

                // Glow tracking
                const glow = card.querySelector('.card-glow');
                if (glow) {
                    const pctX = (x / rect.width)  * 100;
                    const pctY = (y / rect.height) * 100;
                    card.style.setProperty('--mouse-x', pctX + '%');
                    card.style.setProperty('--mouse-y', pctY + '%');
                }
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });

            card.addEventListener('mouseenter', () => {
                card.style.transition = 'transform 0.1s ease, box-shadow 0.3s ease, border-color 0.3s ease';
            });

            card.addEventListener('mouseleave', () => {
                card.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            });
        });
    }

    /* ══════════════════════════════════════════
       PROJECT MODAL
    ══════════════════════════════════════════ */
    window.openProjectModal = function (data) {
        const modal  = document.getElementById('projectModal');
        if (!modal) return;

        document.getElementById('modalCategory').textContent    = data.category ? data.category.toUpperCase() : '';
        document.getElementById('modalTitle').textContent       = data.title || '';
        document.getElementById('modalDescription').textContent = data.description || '';

        // Tech tags
        const techEl = document.getElementById('modalTech');
        techEl.innerHTML = '';
        (data.techStack || []).forEach(tech => {
            const span = document.createElement('span');
            span.className = 'tech-tag';
            span.textContent = tech;
            techEl.appendChild(span);
        });

        // Links
        const demoEl   = document.getElementById('modalDemo');
        const githubEl = document.getElementById('modalGithub');
        if (data.demoUrl && data.demoUrl !== 'null') {
            demoEl.href = data.demoUrl;
            demoEl.style.display = 'inline-flex';
        } else {
            demoEl.style.display = 'none';
        }
        if (data.githubUrl && data.githubUrl !== 'null') {
            githubEl.href = data.githubUrl;
            githubEl.style.display = 'inline-flex';
        } else {
            githubEl.style.display = 'none';
        }

        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.closeProjectModal = function () {
        const modal = document.getElementById('projectModal');
        if (modal) {
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }
    };

    // Close on overlay click
    document.addEventListener('click', (e) => {
        const modal = document.getElementById('projectModal');
        if (modal && e.target === modal) closeProjectModal();
    });

    // Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeProjectModal();
    });

    /* ══════════════════════════════════════════
       CONTACT FORM
    ══════════════════════════════════════════ */
    function initContactForm() {
        const form      = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        if (!form) return;

        const validators = {
            name:    v => v.trim().length >= 2 ? '' : 'Nama minimal 2 karakter.',
            email:   v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'Format email tidak valid.',
            message: v => v.trim().length >= 10 ? '' : 'Pesan minimal 10 karakter.',
        };

        function showError(field, msg) {
            const el = document.getElementById(field + '-error');
            const wrapper = el?.closest('.input-wrapper') ?? el?.previousElementSibling;
            if (!el) return;
            el.innerHTML = msg ? `<i class="fas fa-exclamation-circle"></i> ${msg}` : '';
            el.classList.toggle('visible', !!msg);
            if (wrapper && wrapper.classList.contains('input-wrapper')) {
                wrapper.classList.toggle('has-error', !!msg);
            }
        }

        /* Real-time validation */
        ['name', 'email', 'message'].forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (input) {
                input.addEventListener('blur',  () => showError(field, validators[field](input.value)));
                input.addEventListener('input', () => {
                    if (document.getElementById(field + '-error')?.classList.contains('visible')) {
                        showError(field, validators[field](input.value));
                    }
                });
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            /* Validate all fields */
            let valid = true;
            ['name', 'email', 'message'].forEach(field => {
                const input  = form.querySelector(`[name="${field}"]`);
                const err    = validators[field](input?.value || '');
                showError(field, err);
                if (err) valid = false;
            });

            if (!valid) return;

            /* Show loading */
            submitBtn.classList.add('is-loading');
            submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                const token    = document.querySelector('meta[name="csrf-token"]')?.content;

                const res = await fetch('/contact', {
                    method:  'POST',
                    headers: {
                        'X-CSRF-TOKEN': token || '',
                        'Accept':       'application/json',
                    },
                    body: formData,
                });

                const data = await res.json();

                if (data.success) {
                    form.reset();
                    /* Clear labels */
                    form.querySelectorAll('input, textarea').forEach(el => el.blur());
                    showSuccessNotification();
                } else {
                    showErrorNotification('Terjadi kesalahan. Silakan coba lagi.');
                }
            } catch {
                showErrorNotification('Gagal mengirim pesan. Periksa koneksi internet Anda.');
            } finally {
                submitBtn.classList.remove('is-loading');
                submitBtn.disabled = false;
            }
        });
    }

    function showSuccessNotification() {
        const notif = document.getElementById('successNotif');
        if (!notif) return;
        notif.style.display = 'flex';
        notif.style.animation = 'slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
        setTimeout(() => {
            notif.style.opacity = '0';
            notif.style.transform = 'translateX(100%)';
            notif.style.transition = 'all 0.4s ease';
            setTimeout(() => {
                notif.style.display = 'none';
                notif.style.opacity = '';
                notif.style.transform = '';
                notif.style.transition = '';
            }, 400);
        }, 5000);
    }

    function showErrorNotification(msg) {
        const existing = document.getElementById('errorNotif');
        if (existing) existing.remove();

        const notif = document.createElement('div');
        notif.id = 'errorNotif';
        notif.className = 'error-notif';
        notif.innerHTML = `
            <div class="notif-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div class="notif-content">
                <strong>Oops!</strong>
                <p>${msg}</p>
            </div>
            <button class="notif-close" onclick="this.closest('.error-notif').remove()">
                <i class="fas fa-times"></i>
            </button>`;
        document.body.appendChild(notif);

        setTimeout(() => {
            notif.style.opacity = '0';
            notif.style.transform = 'translateX(100%)';
            notif.style.transition = 'all 0.4s ease';
            setTimeout(() => notif.remove(), 400);
        }, 5000);
    }

    /* ══════════════════════════════════════════
       AOS — Animate On Scroll
    ══════════════════════════════════════════ */
    function initAOS() {
        const elements = document.querySelectorAll('[data-aos]');
        if (!elements.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.aosDelay || 0;
                    setTimeout(() => entry.target.classList.add('aos-animated'), parseInt(delay));
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -60px 0px' });

        elements.forEach(el => observer.observe(el));
    }

    /* ══════════════════════════════════════════
       PARALLAX SCROLLING
    ══════════════════════════════════════════ */
    function initParallax() {
        const parallaxEls = document.querySelectorAll('.parallax-bg');
        if (!parallaxEls.length) return;

        function onScroll() {
            const scrolled = window.scrollY;
            parallaxEls.forEach(el => {
                const section = el.closest('section');
                if (!section) return;
                const rect   = section.getBoundingClientRect();
                const center = rect.top + rect.height / 2 - window.innerHeight / 2;
                el.style.transform = `translateY(${center * 0.2}px)`;
            });
        }

        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* ══════════════════════════════════════════
       SMOOTH SCROLL
    ══════════════════════════════════════════ */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', (e) => {
                const target = document.querySelector(anchor.getAttribute('href'));
                if (!target) return;
                e.preventDefault();

                const offset = document.getElementById('navbar')?.offsetHeight || 80;
                const top    = target.getBoundingClientRect().top + window.scrollY - offset;

                window.scrollTo({ top, behavior: 'smooth' });
            });
        });
    }

    /* ══════════════════════════════════════════
       HERO SECTION EFFECTS
    ══════════════════════════════════════════ */
    function initHeroEffects() {
        /* Floating shapes subtle movement */
        const shapes = document.querySelectorAll('.floating-shapes .shape');
        document.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth  - 0.5) * 2;
            const y = (e.clientY / window.innerHeight - 0.5) * 2;
            shapes.forEach((shape, i) => {
                const depth = (i + 1) * 0.3;
                shape.style.transform = `translate(${x * depth * 8}px, ${y * depth * 8}px)`;
            });
        }, { passive: true });
    }

    /* ══════════════════════════════════════════
       SCROLL TO TOP
    ══════════════════════════════════════════ */
    function initScrollReveal() {
        /* Add stagger delays to skill cards */
        document.querySelectorAll('.skill-card').forEach((card, i) => {
            card.setAttribute('data-aos-delay', (i % 6) * 60);
        });

        /* Add stagger to project cards */
        document.querySelectorAll('.project-card').forEach((card, i) => {
            card.setAttribute('data-aos-delay', (i % 3) * 100);
        });
    }

    /* ══════════════════════════════════════════
       INIT ALL
    ══════════════════════════════════════════ */
    function init() {
        initLoadingScreen();
        initNavbar();
        initTypingAnimation();
        initCounters();
        initSkillBars();
        initSkillTabs();
        initProjectFilters();
        initCardTilt();
        initContactForm();
        initParallax();
        initSmoothScroll();
        initHeroEffects();
        initScrollReveal();
        /* AOS last — after delays applied */
        requestAnimationFrame(initAOS);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
