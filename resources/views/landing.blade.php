<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUMA — Academic Productivity Workspace</title>
    <meta name="description" content="LUMA helps students manage subjects, topics, materials, assignments, study schedules, and academic progress in one tidy space.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <x-ui-styles />
</head>
<body>
    <div class="landing">
        <header class="landing-nav-wrap">
            <div class="landing-inner">
                <header class="landing-nav">
                    <a class="brand" href="{{ route('home') }}">LUMA<span>.</span></a>
                    <nav aria-label="Main navigation">
                        <a class="nav-link" href="#fitur">Features</a>
                        <a class="nav-link" href="#how-it-works">How it works</a>
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                        @if (Route::has('register'))
                            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a>
                        @endif
                    </nav>
                </header>
            </div>
        </header>

        <div class="landing-inner">
            <section class="landing-hero">
                <div class="hero-copy">
                    <span class="eyebrow">Academic productivity workspace</span>
                    <h1>Academic workspace<br><em>for your studies.</em></h1>
                    <p class="lede">
                        LUMA helps you manage subjects, learning topics, materials, assignments, and study plans.
                        Track progress per subject and keep your academic work in one place.
                    </p>
                    <div class="landing-cta">
                        <a class="btn btn-primary" href="{{ route('register') }}"><span class="btn-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17 17 7M8 7h9v9"/></svg></span>Create account</a>
                        <a class="btn btn-ghost" href="{{ route('login') }}">Login</a>
                    </div>
                </div>

                <div class="hero-cards">
                    <div class="card hero-card">
                        <span class="hero-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20v3H6.5A2.5 2.5 0 0 1 4 20.5z"/></svg>
                        </span>
                        <div>
                            <h3>Organize Your Subjects</h3>
                            <p>Keep all your subjects in one place.</p>
                        </div>
                    </div>
                    <div class="card hero-card">
                        <span class="hero-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3.5" y="5" width="17" height="15" rx="3"/><path d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                        </span>
                        <div>
                            <h3>Plan Your Study</h3>
                            <p>Create study schedules with ease.</p>
                        </div>
                    </div>
                    <div class="card hero-card">
                        <span class="hero-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
                        </span>
                        <div>
                            <h3>Track Progress</h3>
                            <p>Monitor your learning progress.</p>
                        </div>
                    </div>
                    <div class="card hero-card">
                        <span class="hero-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m12 3 2.7 5.7 6.3.8-4.6 4.3 1.2 6.2L12 17l-5.6 3 1.2-6.2L3 9.5l6.3-.8z"/></svg>
                        </span>
                        <div>
                            <h3>Achieve More</h3>
                            <p>Reach your academic goals.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="landing-inner">
            <section class="landing-section" id="how-it-works">
                <div class="card how-panel">
                    <div class="landing-section-head">
                        <span class="eyebrow">How it works</span>
                        <h2>Start with subjects, finish with real progress.</h2>
                    </div>

                    <div class="how-steps">
                        <div class="how-step">
                            <span class="step-num">1</span>
                            <h3>Add subject</h3>
                            <p>Just name and semester. Code and credits can be added later.</p>
                        </div>
                        <div class="how-step">
                            <span class="step-num">2</span>
                            <h3>Organize topics and materials</h3>
                            <p>List topics to study, then upload supporting materials.</p>
                        </div>
                        <div class="how-step">
                            <span class="step-num">3</span>
                            <h3>Record assignments and schedules</h3>
                            <p>Enter assignment deadlines, then schedule study sessions in the planner.</p>
                        </div>
                        <div class="how-step">
                            <span class="step-num">4</span>
                            <h3>Track progress</h3>
                            <p>Mark completed topics and view progress for each subject.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="landing-section" id="fitur">
                <div class="landing-section-head">
                    <span class="eyebrow">Features</span>
                    <h2>All academic needs, in one flow.</h2>
                    <p>Every feature is designed to connect, not a pile of separate menus.</p>
                </div>

                <div class="grid grid-3">
                    <div class="feature-card">
                        <span class="num">01</span>
                        <h3>Subjects</h3>
                        <p>Record name, code, semester, and credits. All subjects are organized neatly as a private library.</p>
                    </div>
                    <div class="feature-card">
                        <span class="num">02</span>
                        <h3>Learning topics</h3>
                        <p>Break subjects into topics with status Not Started, In Progress, and Completed.</p>
                    </div>
                    <div class="feature-card">
                        <span class="num">03</span>
                        <h3>Materials</h3>
                        <p>Upload PDF, documents, presentations, or images. Files are stored privately and can only be downloaded by the account owner.</p>
                    </div>
                    <div class="feature-card">
                        <span class="num">04</span>
                        <h3>Assignments &amp; deadlines</h3>
                        <p>Manage assignments with deadlines and status. Assignments past their deadline are marked automatically.</p>
                    </div>
                    <div class="feature-card">
                        <span class="num">05</span>
                        <h3>Study planner</h3>
                        <p>Schedule study sessions per subject in the calendar. Assignment deadlines are also shown for easy planning.</p>
                    </div>
                    <div class="feature-card">
                        <span class="num">06</span>
                        <h3>Academic progress</h3>
                        <p>Percentage is calculated from completed topics per subject, not from the number of uploaded files.</p>
                    </div>
                </div>
            </section>

            <section class="landing-section">
                <div class="landing-closing">
                    <span class="eyebrow">Start now</span>
                    <h2>A study space waiting to be organized.</h2>
                    <p>Register as a regular user. No payment data or integrations are required.</p>
                    <div class="landing-cta" style="justify-content: center;">
                        <a class="btn btn-primary" href="{{ route('register') }}">Create LUMA account</a>
                        <a class="btn btn-ghost" href="{{ route('login') }}">Already have an account? Login</a>
                    </div>
                </div>
            </section>

            <footer class="landing-footer">
                <span>LUMA — Academic productivity workspace</span>
                <span>Designed for focused study.</span>
            </footer>
        </div>
    </div>
    <script>
        (function () {
            var nav = document.querySelector('.landing-nav');
            if (nav) {
                var onScroll = function () {
                    if (window.scrollY > 24) { nav.classList.add('is-scrolled'); }
                    else { nav.classList.remove('is-scrolled'); }
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); }
                    });
                }, { threshold: 0.12 });
                document.querySelectorAll('.landing-section').forEach(function (el) { io.observe(el); });
            } else {
                document.querySelectorAll('.landing-section').forEach(function (el) { el.classList.add('is-visible'); });
            }
            if (window.matchMedia('(pointer: coarse)').matches) { return; }
            var dot = document.createElement('div');
            dot.className = 'luma-pointer';
            document.body.appendChild(dot);
            var x = window.innerWidth / 2, y = window.innerHeight / 2, tx = x, ty = y;
            window.addEventListener('mousemove', function (e) { tx = e.clientX; ty = e.clientY; });
            document.addEventListener('mouseover', function (e) {
                var t = e.target;
                if (t && (t.matches('a, button, .btn, .nav-link') || t.closest('a, button'))) { dot.classList.add('is-hover'); }
                else { dot.classList.remove('is-hover'); }
            });
            function loop() {
                x += (tx - x) * 0.18; y += (ty - y) * 0.18;
                dot.style.transform = 'translate(' + x + 'px, ' + y + 'px) translate(-50%, -50%)';
                requestAnimationFrame(loop);
            }
            loop();
        })();
    <script>
        (function () {
            var cards = document.querySelectorAll(".card, .feature-card, .hero-card, .stat, .auth-card");
            cards.forEach(function (card) {
                card.addEventListener("mousemove", function (e) {
                    var r = card.getBoundingClientRect();
                    var x = (e.clientX - r.left) / r.width - 0.5;
                    var y = (e.clientY - r.top) / r.height - 0.5;
                    card.style.transform = "perspective(900px) rotateY(" + (x * 12) + "deg) rotateX(" + (-y * 12) + "deg) scale(1.04)";
                });
                card.addEventListener("mouseleave", function () { card.style.transform = ""; });
            });
            var hero = document.querySelector(".landing-hero");
            window.addEventListener("scroll", function () {
                var p = Math.min(window.scrollY / 700, 1);
                if (hero) { hero.style.transform = "perspective(1200px) scale(" + (1 + p * 0.03) + ")"; }
            });
        })();
    </script>
    </script>
</body>
</html>
