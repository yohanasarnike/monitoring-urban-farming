<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Monitoring Urban Farming</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            overflow-x: hidden;
            background: #10291d;
        }

        /* ==============================
           BACKGROUND
        ============================== */

        .background {
            position: fixed;
            inset: 0;
            z-index: -2;

            background-image: url("{{ asset('img/dash.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            animation: backgroundZoom 25s ease-in-out infinite alternate;
        }

        .background::after {
            content: "";
            position: absolute;
            inset: 0;

            background:
                linear-gradient(to bottom,
                    rgba(5, 28, 17, 0.62) 0%,
                    rgba(8, 39, 23, 0.58) 45%,
                    rgba(3, 20, 12, 0.82) 100%),
                linear-gradient(90deg,
                    rgba(4, 30, 18, 0.58),
                    rgba(4, 30, 18, 0.12));
        }

        /* ==============================
           NAVBAR
        ============================== */

        .navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 90px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 5%;
            z-index: 10;
            background: linear-gradient(to bottom,
                    rgba(5, 24, 15, 0.55),
                    transparent);
            animation: fadeDown 1s ease forwards;
        }

        .logo {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: #ffffff;
        }

        .logo span {
            color: #a6db65;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .nav-menu a {
            text-decoration: none;
            color: #ffffff;

            font-size: 0.95rem;
            font-weight: 600;

            padding: 11px 25px;
            border-radius: 30px;

            transition: all 0.3s ease;
        }

        .btn-login {
            border: 1px solid rgba(255, 255, 255, 0.65);
            background: rgba(255, 255, 255, 0.06);
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-3px);
        }

        .btn-register {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 25px;
            border-radius: 8px;
            background: #ffffff2d;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background: #b5e77a;
            ;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 139, 87, 0.3);
        }

        /* ==============================
           HERO SECTION
        ============================== */

        .hero {
            min-height: 100vh;
            min-height: 100svh;

            display: flex;
            justify-content: center;
            align-items: center;

            text-align: center;

            padding: 120px 7% 80px;
        }

        .hero-content {
            width: 100%;
            max-width: 950px;
        }

        .tagline {
            display: inline-block;

            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;

            color: #b9e77d;

            margin-bottom: 25px;

            animation: fadeUp 1s ease 0.2s both;
        }

        .hero h1 {
            font-size: clamp(2.1rem, 6vw, 5.2rem);
            font-weight: 800;

            line-height: 1.16;
            letter-spacing: -2px;

            margin-bottom: 25px;

            text-shadow: 0 4px 25px rgba(0, 0, 0, 0.25);

            animation: fadeUp 1s ease 0.45s both;
        }

        .hero h1 span {
            color: #b5e77a;
        }

        .description {
            max-width: 720px;
            margin: 0 auto 38px;

            color: rgba(255, 255, 255, 0.88);

            font-size: 1.08rem;
            font-weight: 400;
            line-height: 1.9;

            animation: fadeUp 1s ease 0.7s both;
        }

        /* ==============================
           HERO BUTTON
        ============================== */

        .hero-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;

            animation: fadeUp 1s ease 0.95s both;
        }

        .hero-buttons a {
            display: inline-flex;
            justify-content: center;
            align-items: center;

            gap: 10px;

            padding: 15px 30px;
            border-radius: 40px;

            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;

            transition: all 0.3s ease;
        }

        .btn-start {
            color: #17351d;
            background: #b5e77a;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-start:hover {
            background: #d0f49b;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(181, 231, 122, 0.3);
        }

        .btn-info {
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
        }

        .btn-info:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-5px);
        }

        /* ==============================
           BOTTOM FEATURES
        ============================== */

        .features {
            display: flex;
            justify-content: center;
            align-items: center;

            gap: 35px;
            margin-top: 65px;

            animation: fadeUp 1s ease 1.2s both;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 10px;

            color: rgba(255, 255, 255, 0.9);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .feature-icon {
            width: 42px;
            height: 42px;

            display: flex;
            justify-content: center;
            align-items: center;

            border-radius: 50%;

            color: #c3ed8b;
            font-size: 1.2rem;

            background: rgba(172, 220, 113, 0.16);
            border: 1px solid rgba(181, 231, 122, 0.35);
        }

        /* ==============================
           SCROLL INDICATOR
        ============================== */

        .scroll-indicator {
            position: absolute;
            bottom: 25px;
            left: 50%;

            transform: translateX(-50%);

            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
            letter-spacing: 2px;

            animation: floating 2s ease-in-out infinite;
        }

        .scroll-indicator span {
            display: block;
            text-align: center;
            font-size: 1.5rem;
            margin-top: 5px;
        }

        /* ==============================
           ANIMATIONS
        ============================== */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes backgroundZoom {
            from {
                transform: scale(1);
            }

            to {
                transform: scale(1.10);
            }
        }

        @keyframes floating {

            0%,
            100% {
                transform: translate(-50%, 0);
            }

            50% {
                transform: translate(-50%, -10px);
            }
        }

        /* ==============================
           RESPONSIVE
        ============================== */

        @media (max-width: 768px) {

            .navbar {
                height: 75px;
                padding: 0 5%;
            }

            .logo {
                font-size: 1.1rem;
            }

            .nav-menu {
                gap: 5px;
            }

            .nav-menu a {
                font-size: 0.78rem;
                padding: 9px 14px;
            }

            .hero {
                padding: 120px 6% 90px;
            }

            .tagline {
                font-size: 0.75rem;
                letter-spacing: 2px;
            }

            .hero h1 {
                font-size: clamp(1.3rem, 9vw, 3.8rem);
                letter-spacing: -1.5px;
            }

            .description {
                font-size: 14px;
                line-height: 1.7;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 12px;
            }

            .hero-buttons a {
                width: 100%;
                max-width: 270px;
                padding: 13px 20px;
            }

            .features {
                flex-wrap: wrap;
                gap: 18px;
                margin-top: 45px;
            }

            .feature {
                font-size: 0.72rem;
            }

            .feature-icon {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }

            .scroll-indicator {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .logo {
                font-size: 0.95rem;
            }

            .nav-menu a {
                padding: 8px 10px;
                font-size: 0.7rem;
            }

            .features {
                gap: 12px;
            }
        }

        /* Menghormati pengaturan reduce motion */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- Background -->
    <div class="background"></div>

    <!-- Navbar -->


    <!-- Hero Section -->
    <main>

        <section class="hero">

            <div class="hero-content">

                {{-- <span class="tagline">
                    🌱 Selamat Datang di Sistem
                </span> --}}

                <h1>
                    Monitoring <span>Urban Farming</span>
                </h1>

                <p class="description">
                    Pantau dan kelola pertumbuhan tanaman kamu
                    dengan lebih mudah dan efisien.
                    Jadikan pengelolaan urban farming lebih praktis,
                    terarah, dan terorganisir.
                </p>

                <div class="hero-buttons">

                    <a href="{{ route('login') }}" class="btn-start">
                        Mulai Sekarang
                    </a>

                </div>

                <!-- Fitur Singkat -->
                <div class="features" id="fitur">

                    <div class="feature">
                        <div class="feature-icon">🌱</div>
                        <span>Pantau Pertumbuhan</span>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">📊</div>
                        <span>Kelola Data Tanaman</span>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">💬</div>
                        <span>Konsultasi Tanaman</span>
                    </div>

                </div>

            </div>

        </section>

    </main>

</body>

</html>
