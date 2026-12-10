
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Monitoring Urban Farming</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            margin: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #fff3ea;
            overflow: hidden;
        }

        /* BACKGROUND LOGIN */
        .login-page {
            position: relative;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            min-height: 0;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;

            padding: 60px 7%;
            overflow: hidden;

            background:
                linear-gradient(
                    90deg,
                    rgba(5, 28, 19, 0.88) 0%,
                    rgba(8, 39, 26, 0.72) 48%,
                    rgba(8, 39, 26, 0.48) 100%
                ),
                url('{{ asset("img/login.jpeg") }}');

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
            padding: 0;

            animation: fadeLeft 1s ease forwards;
        }

        .intro-title {
            max-width: 600px;
            margin-bottom: 18px;

            font-size: clamp(42px, 4.5vw, 62px);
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

            margin-right: 0;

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
            font-size: 25px;
            font-weight: 700;
            color: #263b2e;
        }

        /* PESAN VALIDASI */
        .success-message {
            padding: 12px;
            margin-bottom: 16px;

            border-radius: 10px;
            background: #e0f2df;
            color: #27633d;
            font-size: 12px;
        }

        .error-message {
            padding: 12px;
            margin-bottom: 16px;

            border-radius: 10px;
            background: #ffe3e0;
            color: #a42323;
            font-size: 12px;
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

        /* LUPA PASSWORD */
        .forgot-link {
            display: block;
            margin-top: -7px;
            margin-bottom: 22px;

            text-align: right;
            font-size: 11px;
            font-weight: 600;
            color: #496344;
            text-decoration: none;

            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #78a94c;
            text-decoration: underline;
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

        /* PEMBATAS */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 21px 0;

            color: #7d887a;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #d4ddcf;
        }

        /* GOOGLE */
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            width: 100%;
            min-height: 47px;
            padding: 10px;

            border: 1px solid #e4e9e0;
            border-radius: 10px;

            background: #fff;
            color: #344b39;

            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;

            transition: all 0.3s ease;
        }

        .btn-google:hover {
            background: #f2f7ee;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(0, 0, 0, 0.08);
        }

        .btn-google svg {
            width: 20px;
            height: 20px;
        }

        /* LINK REGISTER */
        .register-text {
            margin-top: 21px;

            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #53604f;
        }

        .register-link {
            color: #578c3c;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .register-link:hover {
            color: #83b94e;
            text-decoration: underline;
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

                background-position: center;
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

        /* responsive hp */
        /* html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            overflow: hidden;
        } */
    </style>
</head>

<body>

    <!-- Container Start -->
    <main class="login-page">
        <div class="brand">UrbanFarming</div>

        <div class="intro">
            <h1 class="intro-title">Selamat Datang</h1>
            <p class="intro-description">Mulai perjalanan menanam yang lebih mudah, teratur, dan berkelanjutan</p>
        </div>

        <div class="login-form">
            <h2 class="login-title">Masuk ke Akunmu</h2>

            <!-- pesan ketikan validasi berhasil -->
            @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
            @endif

            <!-- pesan erro akan tampil ketika validasinya error -->
            @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                <div> {{ $error }}</div>
                @endforeach
            </div>
            @endif

            <!-- form akan dikirimkan ke route 'login' menggunakan methode post -->
            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <!-- input email start -->
                <div class="form-group">
                    <label for="email">Alamat email</label>
                    <div class="input-box">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email kamu"
                            autocomplete="email"
                            required>
                    </div>
                </div>
                <!-- Input email end -->

                <!-- input password start -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-box">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password kamu"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password">

                            <!-- Ketika Mata tertutup untuk kondisi awalnya -->
                            <svg id="eyeClosed"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M3 3l18 18"></path>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 7 9 7a15.5 15.5 0 0 1-4 4.8"></path>
                                <path d="M6.6 6.6C4.1 8.2 3 12 3 12s4 7 9 7a10 10 0 0 0 4-.8"></path>
                            </svg>

                            <!-- Mata terbuka: ketika password terlihat -->
                            <svg id="eyeOpen"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                style="display: none;">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <!-- input password End -->

                {{-- <!-- lupa password start -->
                <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a> --}}

                <!-- buttono login -->
                <button type="submit" class="btn-login">Login</button>
            </form>

            {{-- <!-- pembatas -->
            <div class="divider">atau</div>

            <!-- Tombol goggle -->
            <a href="#" class="btn-google">
                <!-- Logo Google -->
                <svg viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.3l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"></path>
                    <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.4-4.1 7.1-10.1 7.1-17.5z"></path>
                    <path fill="#FBBC05" d="M10.5 28.6A14.5 14.5 0 0 1 9.5 24c0-1.6.3-3.1.8-4.6l-7.9-6.1A24 24 0 0 0 0 24c0 3.9.9 7.5 2.6 10.7l7.9-6.1z"></path>
                    <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.5-5.8c-2.1 1.4-4.8 2.3-8.4 2.3-6.3 0-11.6-4.1-13.5-9.9l-7.9 6.1C6.5 42.6 14.6 48 24 48z"></path>
                </svg>
                Lanjutkan dengan Google
            </a> --}}
            <!-- lupa password end -->

            <!-- Link ke halaman registrasinya -->
            <div class="register-text">
                Belum punya akun?
                <a href="{{ route('register.submit') }}" class="register-link">Daftar &gt;</a>
            </div>
        </div>
    </main>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            } else {
                input.type = 'password';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            }
        }
    </script>
</body>

</html>
