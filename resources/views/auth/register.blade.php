
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Urban Farming</title>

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

        /* REGISTER PAGE */
        .register-page {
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
        .register-brand {
            position: absolute;
            top: 28px;
            left: 7%;
            z-index: 2;

            font-size: 23px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #fff3ea;
        }

        /* INTRODUCTION */
        .register-intro {
            flex: 1;
            max-width: 520px;

            animation: fadeLeft 1s ease forwards;
        }

        .register-intro h1 {
            max-width: 600px;
            margin-bottom: 18px;

            font-size: clamp(42px, 4.5vw, 62px);
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -2px;
            color: #fff3ea;
        }

        .register-intro p {
            max-width: 470px;

            font-size: 17px;
            line-height: 1.8;
            font-weight: 400;
            color: #d8e5d9;
        }

        /* REGISTER CARD */
        .register-card {
            position: relative;
            z-index: 2;

            width: 420px;
            max-width: 100%;
            padding: 32px 30px;

            margin-right: 0;

            background: rgba(241, 247, 235, 0.94);
            color: #263b2e;

            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 22px;

            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.25);

            animation: fadeUp 0.9s ease forwards;
        }

        .register-heading {
            margin-bottom: 22px;

            text-align: center;
            font-size: 25px;
            font-weight: 700;
            color: #263b2e;
        }

        /* ERROR MESSAGE */
        .register-error {
            padding: 11px 13px;
            margin-bottom: 16px;

            border-radius: 9px;
            background: #ffe3e0;
            color: #a42323;
            font-size: 12px;
        }

        .register-success {
            padding: 11px 13px;
            margin-bottom: 16px;

            border-radius: 9px;
            background: #e0f2df;
            color: #27633d;
            font-size: 12px;
        }

        /* FORM */
        .register-group {
            margin-bottom: 16px;
        }

        .register-group label {
            display: block;
            margin-bottom: 7px;
            padding-left: 2px;

            font-size: 12px;
            font-weight: 600;
            color: #344b39;
        }

        .register-input {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 9px 13px;

            background: #fff;
            border: 1px solid #e3e9df;
            border-radius: 10px;
            outline: none;

            font-family: inherit;
            font-size: 13px;
            color: #263b2e;

            transition: all 0.25s ease;
        }

        .register-input:focus {
            border-color: #7eae68;
            box-shadow: 0 0 0 3px rgba(126, 174, 104, 0.17);
        }

        .register-input::placeholder {
            color: #9a9f96;
        }

        /* BUTTON */
        .register-button {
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

        .register-button:hover {
            background: #a5d85e;
            color: #193c25;
            border-color: #a5d85e;

            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(87, 143, 65, 0.25);
        }

        .register-button:active {
            transform: translateY(0);
        }

        /* DIVIDER */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 17px 0;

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
            min-height: 45px;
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

        /* LOGIN LINK */
        .register-footer {
            margin-top: 20px;

            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #53604f;
        }

        .register-footer a {
            color: #578c3c;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .register-footer a:hover {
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
            .register-page {
                padding: 60px 4%;
                gap: 25px;
            }

            .register-brand {
                left: 4%;
            }

            .register-intro h1 {
                font-size: 43px;
            }

            .register-intro p {
                font-size: 15px;
            }

            .register-card {
                width: 390px;
                padding: 30px 25px;
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 768px) {
            body {
                overflow-y: auto;
            }

            .register-page {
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

            .register-brand {
                top: 25px;
                left: 25px;
                font-size: 20px;
            }

            .register-intro {
                flex: none;
                width: 100%;
                max-width: 420px;
                text-align: center;
            }

            .register-intro h1 {
                font-size: 36px;
                letter-spacing: -1px;
                margin-bottom: 10px;
            }

            .register-intro p {
                font-size: 13px;
                line-height: 1.7;
            }

            .register-card {
                width: 100%;
                max-width: 420px;
                padding: 30px 23px;
            }

            .register-heading {
                font-size: 22px;
            }
        }

        @media (max-width: 400px) {
            .register-intro h1 {
                font-size: 30px;
            }

            .register-card {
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

    <main class="register-page">

        <div class="register-brand">UrbanFarming</div>

        <section class="register-intro">
            <h1>Selamat Datang</h1>

            <p>
                Ayo mulai perjalanan
                menanam yang lebih mudah dan teratur.
            </p>
        </section>

        <section class="register-card">

            <h2 class="register-heading">
                Buat Akunmu
            </h2>

            <!-- pesan error validasi -->
            @if ($errors->any())
            <div class="register-error">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            {{-- Pesan berhasil --}}
            @if (session('success'))
            <div class="register-success">
                {{ session('success') }}
            </div>
            @endif

            <!-- form register -->
            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="register-group">
                    <label for="nama">Nama lengkap</label>

                    <input
                        class="register-input"
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama kamu"
                        autocomplete="name"
                        required>
                </div>

                <div class="register-group">
                    <label for="email">Alamat email</label>

                    <input
                        class="register-input"
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email kamu"
                        autocomplete="email"
                        required>
                </div>

                <div class="register-group">
                    <label for="password">Password</label>

                    <input
                        class="register-input"
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Buat password"
                        autocomplete="new-password"
                        required>
                </div>

                <button type="submit" class="register-button">
                    Daftar
                </button>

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
            </form>

            <div class="register-footer">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login &gt;</a>
            </div>

        </section>
    </main>

</body>

</html>
