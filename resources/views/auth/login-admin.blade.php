<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Sistem Monitoring Urban Farming</title>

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

        html,
        body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #fff3ea;
            overflow: hidden;
        }

        /* BACKGROUND */
        .login-page {
            position: relative;
            width: 100%;
            height: 100vh;
            height: 100dvh;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;

            padding: 60px 7%;
            overflow: hidden;

            background:
                linear-gradient(90deg,
                    rgba(5, 28, 19, 0.88) 0%,
                    rgba(8, 39, 26, 0.72) 48%,
                    rgba(8, 39, 26, 0.48) 100%),
                url('{{ asset('img/login.jpeg') }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* BRAND */
        .brand {
            position: absolute;
            top: 28px;
            left: 7%;
            z-index: 2;

            font-size: 23px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #fff3ea;
        }

        /* INTRO */
        .intro {
            flex: 1;
            max-width: 520px;
            animation: fadeLeft 1s ease forwards;
        }

        .intro-title {
            max-width: 600px;
            margin-bottom: 18px;

            font-size: clamp(32px, 4.5vw, 62px);
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -2px;
            color: #fff3ea;
        }

        .intro-description {
            max-width: 470px;
            font-size: 17px;
            line-height: 1.8;
            font-weight: 400;
            color: #d8e5d9;
        }

        /* LOGIN CARD */
        .login-form {
            position: relative;
            z-index: 2;

            width: 420px;
            max-width: 100%;
            padding: 38px 32px;

            background: rgba(241, 247, 235, 0.94);
            color: #263b2e;

            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 22px;

            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.25);

            animation: fadeUp 0.9s ease forwards;
        }

        .login-title {
            margin-bottom: 28px;

            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #263b2e;
        }

        /* PESAN VALIDASI */
        .success-message,
        .error-message {
            padding: 12px;
            margin-bottom: 16px;
            border-radius: 10px;
            font-size: 12px;
        }

        .success-message {
            background: #e0f2df;
            color: #27633d;
            border: 1px solid #c9e6d0;
        }

        .error-message {
            background: #ffe3e0;
            color: #a42323;
            border: 1px solid #f3cccc;
        }

        /* FORM */
        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            padding-left: 2px;

            font-size: 12px;
            font-weight: 600;
            color: #344b39;
        }

        .input-box {
            display: flex;
            align-items: center;
            gap: 10px;

            width: 100%;
            min-height: 48px;
            padding: 9px 13px;

            background: #fff;
            border: 1px solid #e3e9df;
            border-radius: 10px;

            transition: all 0.25s ease;
        }

        .input-box:focus-within {
            border-color: #7eae68;
            box-shadow: 0 0 0 3px rgba(126, 174, 104, 0.17);
        }

        .input-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            width: 24px;
            height: 24px;
            color: #58734e;
        }

        .input-icon svg,
        .toggle-password svg {
            width: 18px;
            height: 18px;
        }

        .input-box input {
            flex: 1;
            width: 100%;
            min-width: 0;
            padding: 4px 0;

            border: none;
            outline: none;
            background: transparent;

            font-family: inherit;
            font-size: 13px;
            color: #263b2e;
        }

        .input-box input::placeholder {
            color: #9a9f96;
        }

        /* TOGGLE PASSWORD */
        .toggle-password {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            padding: 4px;
            border: none;
            background: transparent;
            color: #386b4b;
            cursor: pointer;
        }

        /* TOMBOL LOGIN */
        .btn-login {
            display: block;
            width: 100%;
            min-height: 47px;
            padding: 12px;

            border: 1px solid #83b65b;
            border-radius: 10px;

            background: #397f55;
            color: #fff;

            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;

            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: #a5d85e;
            color: #193c25;
            border-color: #a5d85e;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(87, 143, 65, 0.25);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* LINK KEMBALI */
        .back-link {
            display: block;
            margin-top: 21px;

            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #53604f;
            text-decoration: none;

            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #83b94e;
            text-decoration: underline;
        }

        .intro-title span {
            color: #a5d85e;
        }

        /* ANIMASI */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* RESPONSIVE DESKTOP */
        @media (max-width: 1024px) {
            .login-page {
                padding: 60px 4%;
                gap: 25px;
            }

            .brand {
                left: 4%;
            }

            .intro-title {
                font-size: 43px;
            }

            .intro-description {
                font-size: 15px;
            }

            .login-form {
                width: 390px;
                padding: 32px 25px;
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 768px) {
            body {
                overflow-y: auto;
            }

            .login-page {
                min-height: 100vh;
                height: auto;

                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 30px;

                padding: 100px 22px 35px;
                overflow: visible;
            }

            .brand {
                top: 25px;
                left: 25px;
                font-size: 20px;
            }

            .intro {
                flex: none;
                width: 100%;
                max-width: 420px;
                text-align: center;
            }

            .intro-title {
                font-size: 36px;
                letter-spacing: -1px;
                margin-bottom: 10px;
            }

            .intro-description {
                font-size: 13px;
                line-height: 1.7;
            }

            .login-form {
                width: 100%;
                max-width: 420px;
                padding: 30px 23px;
            }

            .login-title {
                font-size: 22px;
            }
        }

        @media (max-width: 400px) {
            .intro-title {
                font-size: 30px;
            }

            .login-form {
                padding: 27px 19px;
            }
        }

        /* AKSESIBILITAS */
        @media (prefers-reduced-motion: reduce) {

            .intro,
            .login-form {
                animation: none;
            }

            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <main class="login-page">

        <div class="intro">
            <h1 class="intro-title">Selamat Datang <span>Admin</span> </h1>
            {{-- 
            <p class="intro-description">
                Kelola dan pantau perkembangan tanaman dengan lebih mudah,
                teratur, dan berkelanjutan.
            </p> --}}
        </div>

        <div class="login-form">

            <h2 class="login-title">Login Administrator</h2>

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.process') }}" method="POST">
                @csrf

                <!-- EMAIL -->
                <div class="form-group">
                    <label for="email">Email Admin</label>

                    <div class="input-box">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <path d="m3 7 9 6 9-6"></path>
                            </svg>
                        </span>

                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Masukkan email admin" autocomplete="username" required>
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-box">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            </svg>
                        </span>

                        <input type="password" id="password" name="password" placeholder="Masukkan password admin"
                            autocomplete="current-password" required>

                        <button type="button" class="toggle-password" onclick="togglePassword()"
                            aria-label="Tampilkan password">

                            <svg id="eyeClosed" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3l18 18"></path>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 7 9 7a15.5 15.5 0 0 1-4 4.8"></path>
                                <path d="M6.6 6.6C4.1 8.2 3 12 3 12s4 7 9 7a10 10 0 0 0 4-.8"></path>
                            </svg>

                            <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                style="display: none;">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Masuk sebagai Admin
                </button>

            </form>

        </div>

    </main>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
            const button = document.querySelector('.toggle-password');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
                button.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                input.type = 'password';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
                button.setAttribute('aria-label', 'Tampilkan password');
            }
        }
    </script>

</body>

</html>
