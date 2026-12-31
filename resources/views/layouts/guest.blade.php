<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') · {{ config('app.name', 'LUMA') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <x-ui-styles />
</head>
<body class="font-poppins">
    <div class="auth-bg" aria-hidden="true"></div>
    <div class="auth-layout">
        <div class="auth-orb" aria-hidden="true">
            <div class="orb-core"></div>
            <div class="orb-glow"></div>
        </div>

        <div class="auth-card-wrap">
            <a class="brand" href="{{ route('home') }}" style="justify-content: center; padding: 0;">LUMA<span>.</span></a>

            <div class="auth-card">
                <div class="auth-brand">
                    <small>Academic productivity workspace</small>
                </div>

                <x-flash />

                @yield('content')
            </div>
        </div>

        <div class="auth-orb" aria-hidden="true">
            <div class="orb-core"></div>
            <div class="orb-glow"></div>
        </div>
    </div>
    <script>
        (function () {
            if (window.matchMedia('(pointer: coarse)').matches) { return; }
            var dot = document.createElement('div');
            dot.className = 'luma-pointer';
            document.body.appendChild(dot);
            var x = window.innerWidth / 2, y = window.innerHeight / 2, tx = x, ty = y;
            window.addEventListener('mousemove', function (e) { tx = e.clientX; ty = e.clientY; });
            document.addEventListener('mouseover', function (e) {
                var t = e.target;
                if (t && (t.matches('a, button, input, label, .btn') || t.closest('a, button, label'))) { dot.classList.add('is-hover'); }
                else { dot.classList.remove('is-hover'); }
            });
            function loop() { x += (tx - x) * 0.18; y += (ty - y) * 0.18; dot.style.transform = 'translate(' + x + 'px, ' + y + 'px) translate(-50%, -50%)'; requestAnimationFrame(loop); }
            loop();
        })();
        (function () {
            document.addEventListener('pointerdown', function (e) {
                var target = e.target.closest('.glass, .card, .auth-card, .btn, .icon-btn');
                if (!target) { return; }
                target.classList.add('is-pressed');
                setTimeout(function () { target.classList.remove('is-pressed'); }, 450);
            });
        })();
        (function () {
            document.addEventListener('click', function (e) {
                var target = e.target.closest('.btn, .glass, .card, .auth-card, .icon-btn');
                if (!target) { return; }
                if (getComputedStyle(target).position === 'static') { target.style.position = 'relative'; }
                target.classList.add('ripple-host');
                var rect = target.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height);
                var ripple = document.createElement('span');
                ripple.className = 'ripple';
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
                target.appendChild(ripple);
                setTimeout(function () { ripple.remove(); }, 650);
            });
        })();
    <script>
        (function () {
            setTimeout(function () {
                var card = document.querySelector(".auth-card");
                if (card) { card.classList.add("is-visible"); }
            }, 80);
        })();
    </script>
    <script>
        (function () {
            var card = document.querySelector(".auth-card");
            if (!card) { return; }
            card.addEventListener("mousemove", function (e) {
                var r = card.getBoundingClientRect();
                var x = (e.clientX - r.left) / r.width - 0.5;
                var y = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform = "perspective(900px) rotateY(" + (x * 10) + "deg) rotateX(" + (-y * 10) + "deg) scale(1.03)";
            });
            card.addEventListener("mouseleave", function () { card.style.transform = ""; });
        })();
    </script>
    </script>
</body>
</html>