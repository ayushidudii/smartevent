/* =========================================
   PRAVAH – Main JavaScript
   ========================================= */

document.addEventListener('DOMContentLoaded', function () {

    // ── 1. Loader ──────────────────────────────────────────
    const loader = document.getElementById('loader');
    if (loader) {
        window.addEventListener('load', () => {
            setTimeout(() => loader.classList.add('hidden'), 500);
        });
        setTimeout(() => loader.classList.add('hidden'), 2500);
    }

    // ── 2. AOS Init ────────────────────────────────────────
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 700, once: true, offset: 60, easing: 'ease-out-cubic' });
    }

    // ── 3. Dark / Light Mode ───────────────────────────────
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon   = document.getElementById('themeIcon');
    const html        = document.documentElement;

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        if (themeIcon) {
            themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
        localStorage.setItem('pravah-theme', theme);
    }

    // Load saved theme
    const savedTheme = localStorage.getItem('pravah-theme') || 'light';
    applyTheme(savedTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = html.getAttribute('data-theme');
            applyTheme(current === 'dark' ? 'light' : 'dark');
        });
    }

    // ── 4. Navbar scroll effect ────────────────────────────
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // ── 5. Back to Top ─────────────────────────────────────
    const btt = document.getElementById('backToTop');
    if (btt) {
        window.addEventListener('scroll', () => {
            btt.classList.toggle('visible', window.scrollY > 400);
        });
        btt.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ── 6. Countdown Timer ─────────────────────────────────
    function initCountdown() {
        const eventDate = new Date('2026-09-20T09:00:00');
        const days  = document.getElementById('cd-days');
        const hours = document.getElementById('cd-hours');
        const mins  = document.getElementById('cd-mins');
        const secs  = document.getElementById('cd-secs');

        if (!days) return;

        function update() {
            const now  = new Date();
            const diff = eventDate - now;

            if (diff <= 0) {
                days.textContent = hours.textContent = mins.textContent = secs.textContent = '00';
                return;
            }

            const d = Math.floor(diff / 86400000);
            const h = Math.floor((diff % 86400000) / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);

            days.textContent  = String(d).padStart(2, '0');
            hours.textContent = String(h).padStart(2, '0');
            mins.textContent  = String(m).padStart(2, '0');
            secs.textContent  = String(s).padStart(2, '0');
        }

        update();
        setInterval(update, 1000);
    }
    initCountdown();

    // ── 7. Animated Counters ───────────────────────────────
    function animateCounter(el, target, suffix = '') {
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(current).toLocaleString() + suffix;
        }, 16);
    }

    const counters = document.querySelectorAll('[data-counter]');
    if (counters.length) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.animated) {
                    entry.target.dataset.animated = 'true';
                    const target = parseInt(entry.target.dataset.counter);
                    const suffix = entry.target.dataset.suffix || '';
                    animateCounter(entry.target, target, suffix);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(c => obs.observe(c));
    }

    // ── 8. Smooth Scrolling ────────────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ── 9. Scroll indicator ────────────────────────────────
    const scrollInd = document.querySelector('.scroll-indicator');
    if (scrollInd) {
        scrollInd.addEventListener('click', () => {
            const next = document.querySelector('.hero-section + section') ||
                         document.querySelector('section:nth-of-type(2)');
            if (next) next.scrollIntoView({ behavior: 'smooth' });
        });
    }

    // ── 10. Lightbox ───────────────────────────────────────
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');

    if (lightbox && lightboxImg) {
        document.querySelectorAll('.gallery-item[data-src]').forEach(item => {
            item.addEventListener('click', () => {
                lightboxImg.src = item.dataset.src;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        const closeBtn = document.getElementById('lightboxClose');
        if (closeBtn) {
            closeBtn.addEventListener('click', closeLightbox);
        }
        lightbox.addEventListener('click', e => {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeLightbox();
        });
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        if (lightbox) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    // ── 12. Password Show/Hide ─────────────────────────────
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.closest('.input-group')?.querySelector('input');
            if (!input) return;
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            btn.querySelector('i').className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
        });
    });

    // ── 13. Password Strength ──────────────────────────────
    const passwordInput = document.getElementById('password');
    const strengthFill  = document.getElementById('strengthFill');
    const strengthText  = document.getElementById('strengthText');

    if (passwordInput && strengthFill) {
        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^a-zA-Z0-9]/.test(val)) score++;

            strengthFill.className = 'password-strength-fill strength-' + score;

            const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
            const colors = ['', '#ef4444', '#f97316', '#F4A261', '#22c55e'];
            if (strengthText) {
                strengthText.textContent = score > 0 ? labels[score] : '';
                strengthText.style.color = colors[score];
            }
        });
    }

    // ── 14. Registration form AJAX email check ─────────────
    const emailInput = document.getElementById('email');
    const emailFeedback = document.getElementById('emailFeedback');

    if (emailInput && emailFeedback) {
        let debounceTimer;
        emailInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const email = emailInput.value.trim();
                if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return;

                // Use relative URL so it works on any host/subfolder
                const baseUrl = window.location.pathname.replace(/\/[^/]*$/, '/');
                fetch(baseUrl + 'check_email.php?email=' + encodeURIComponent(email))
                    .then(r => r.json())
                    .then(data => {
                        if (data.exists) {
                            emailFeedback.textContent = '⚠ This email is already registered.';
                            emailFeedback.style.color = '#E84855';
                            emailInput.classList.add('is-invalid');
                        } else {
                            emailFeedback.textContent = '✓ Email available.';
                            emailFeedback.style.color = '#22c55e';
                            emailInput.classList.remove('is-invalid');
                        }
                    })
                    .catch(() => {});
            }, 600);
        });
    }

    // ── 15. Client-side form validation ───────────────────
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            let valid = true;
            const errors = [];

            // Clear previous invalid states
            registerForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

            // Required fields check
            const requiredFields = ['fullname', 'email', 'phone', 'college', 'gender', 'age', 'city', 'event_type', 'password', 'confirm_password'];
            requiredFields.forEach(id => {
                const el = document.getElementById(id);
                if (el && !el.value.trim()) {
                    el.classList.add('is-invalid');
                    valid = false;
                }
            });
            if (!valid) {
                errors.push('All fields are required.');
            }

            // Phone validation
            const phone = document.getElementById('phone');
            if (phone && phone.value.trim() && !/^[6-9][0-9]{9}$/.test(phone.value.trim())) {
                errors.push('Enter a valid 10-digit Indian mobile number.');
                phone.classList.add('is-invalid');
                valid = false;
            }

            // Password match
            const pass  = document.getElementById('password');
            const cpass = document.getElementById('confirm_password');
            if (pass && cpass && pass.value && cpass.value && pass.value !== cpass.value) {
                errors.push('Passwords do not match.');
                cpass.classList.add('is-invalid');
                valid = false;
            }

            // Password min length
            if (pass && pass.value && pass.value.length < 8) {
                errors.push('Password must be at least 8 characters.');
                pass.classList.add('is-invalid');
                valid = false;
            }

            // Age
            const age = document.getElementById('age');
            if (age && age.value && (parseInt(age.value) < 15 || parseInt(age.value) > 60)) {
                errors.push('Age must be between 15 and 60.');
                age.classList.add('is-invalid');
                valid = false;
            }

            // Terms checkbox
            const terms = document.getElementById('terms');
            if (terms && !terms.checked) {
                errors.push('You must agree to the Terms & Conditions.');
                valid = false;
            }

            // Email already taken (live check)
            if (emailInput && emailInput.classList.contains('is-invalid')) {
                errors.push('This email is already registered. Please use another.');
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
                let errDiv = document.getElementById('formErrors');
                if (!errDiv) {
                    errDiv = document.createElement('div');
                    errDiv.id = 'formErrors';
                    errDiv.className = 'alert alert-danger';
                    registerForm.closest('.form-card').insertAdjacentElement('beforebegin', errDiv);
                }
                errDiv.innerHTML = '<ul class="mb-0">' + errors.map(err => `<li>${err}</li>`).join('') + '</ul>';
                errDiv.style.display = 'block';
                errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    // ── 16. Login form validation ─────────────────────────
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            const email = document.getElementById('loginEmail')?.value.trim();
            const pass  = document.getElementById('loginPass')?.value;
            if (!email || !pass) {
                e.preventDefault();
                const errDiv = document.getElementById('loginError');
                if (errDiv) {
                    errDiv.textContent = 'Please fill in all fields.';
                    errDiv.style.display = 'block';
                }
            }
        });
    }

    // ── 17. Toast auto-dismiss ─────────────────────────────
    document.querySelectorAll('.toast').forEach(toast => {
        setTimeout(() => toast.classList.remove('show'), 5000);
    });

    // ── 18. Hero canvas animation ─────────────────────────
    const canvas = document.getElementById('heroCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let particles = [];

        function resize() {
            canvas.width  = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;
        }
        resize();
        window.addEventListener('resize', () => { resize(); initParticles(); });

        function initParticles() {
            particles = [];
            const count = Math.floor((canvas.width * canvas.height) / 14000);
            for (let i = 0; i < count; i++) {
                particles.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    r: Math.random() * 2.5 + 0.5,
                    dx: (Math.random() - 0.5) * 0.6,
                    dy: (Math.random() - 0.5) * 0.6,
                    alpha: Math.random() * 0.5 + 0.1,
                });
            }
        }
        initParticles();

        function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(244, 162, 97, ${p.alpha})`;
                ctx.fill();

                p.x += p.dx;
                p.y += p.dy;

                if (p.x < 0 || p.x > canvas.width)  p.dx *= -1;
                if (p.y < 0 || p.y > canvas.height)  p.dy *= -1;
            });

            // Draw connecting lines
            particles.forEach((p, i) => {
                for (let j = i + 1; j < particles.length; j++) {
                    const d = Math.hypot(particles[j].x - p.x, particles[j].y - p.y);
                    if (d < 100) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(244,162,97,${0.08 * (1 - d/100)})`;
                        ctx.lineWidth = 0.5;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }
            });

            requestAnimationFrame(draw);
        }
        draw();
    }

    // ── 19. Progress bars animate on scroll ───────────────
    const progressBars = document.querySelectorAll('.event-progress-fill[data-width]');
    if (progressBars.length) {
        const obs = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.width = entry.target.dataset.width + '%';
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        progressBars.forEach(b => { b.style.width = '0'; obs.observe(b); });
    }

    // ── 20. Print receipt ─────────────────────────────────
    const printBtn = document.getElementById('printReceipt');
    if (printBtn) {
        printBtn.addEventListener('click', () => window.print());
    }

});
