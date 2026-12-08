<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - UrbanFarming</title>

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
            font-family: 'Poppins', sans-serif;
        }

        body {
            overflow: hidden;
        }

        /* BACKGROUND */
        .forgot-page {
            position: relative;
            width: 100%;
            height: 100vh;
            height: 100dvh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 60px 20px;
            overflow: hidden;

            background:
                linear-gradient(rgba(5, 28, 19, 0.75),
                    rgba(8, 39, 26, 0.65)),
                url("{{ asset('img/dash.png') }}");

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

        /* WELCOME */
        .welcome-text {
            flex: 1;
            max-width: 520px;
            color: #fff3ea;

            animation: fadeLeft 1s ease forwards;
        }

        .welcome-text h1 {
            font-size: clamp(42px, 4.5vw, 62px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -2px;
        }

        /* FORGOT CARD */
        .forgot-card {
            position: relative;
            z-index: 2;

            width: 450px;
            max-width: 100%;
            padding: 42px 35px;

            margin: 0;

            border-radius: 22px;

            background: rgba(241, 247, 235, 0.94);
            backdrop-filter: blur(10px);

            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.25);

            animation: fadeUp 0.9s ease forwards;
        }

        .forgot-card h2 {
            text-align: center;
            color: #263b2e;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        /* DESCRIPTION */
        .description {
            text-align: center;
            color: #687467;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 27px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 19px;
        }

        .form-group input {
            width: 100%;
            height: 48px;
            padding: 0 15px;

            border: 1px solid #e3e9df;
            border-radius: 10px;

            background: #fff;

            font-size: 13px;
            font-family: inherit;
            color: #263b2e;

            outline: none;
            transition: all 0.25s ease;
        }

        .form-group input::placeholder {
            color: #9a9f96;
        }

        .form-group input:focus {
            border-color: #7eae68;
            box-shadow: 0 0 0 3px rgba(126, 174, 104, 0.17);
        }

        /* BUTTON RESET */
        .btn-reset {
            width: 100%;
            min-height: 47px;
            padding: 12px;

            border: 1px solid #83b65b;
            border-radius: 10px;

            background: #397f55;
            color: white;

            font-size: 13px;
            font-weight: 700;
            font-family: inherit;

            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            background: #a5d85e;
            color: #193c25;
            border-color: #a5d85e;

            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(87, 143, 65, 0.25);
        }

        .btn-reset:active {
            transform: translateY(0);
        }

        /* BACK TO LOGIN */
        .back-login {
            display: block;
            text-align: center;

            color: #578c3c;
            text-decoration: none;

            font-size: 12px;
            font-weight: 700;

            margin-top: 23px;
            transition: color 0.2s ease;
        }

        .back-login:hover {
            color: #83b94e;
        }

        /* ERROR */
        .error-message {
            padding: 11px 13px;
            border-radius: 9px;

            background: #ffe3e0;
            color: #a42323;

            font-size: 12px;
            margin-bottom: 17px;
        }

        /* SUCCESS */
        .success-message {
            padding: 11px 13px;
            border-radius: 9px;

            background: #e0f2df;
            color: #27633d;

            text-align: center;
            font-size: 12px;
            margin-bottom: 17px;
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
            .forgot-page {
                padding: 60px 4%;
                gap: 25px;
            }

            .brand {
                left: 4%;
            }

            .welcome-text h1 {
                font-size: 43px;
            }

            .forgot-card {
                width: 420px;
                padding: 35px 28px;
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 768px) {
            body {
                overflow-y: auto;
            }

            .forgot-page {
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

            .welcome-text {
                flex: none;
                width: 100%;
                max-width: 420px;
                text-align: center;
            }

            .welcome-text h1 {
                font-size: 36px;
                letter-spacing: -1px;
            }

            .forgot-card {
                width: 100%;
                max-width: 420px;
                padding: 32px 23px;
            }

            .forgot-card h2 {
                font-size: 22px;
            }

            .description {
                font-size: 12px;
            }
        }

        @media (max-width: 400px) {
            .welcome-text h1 {
                font-size: 30px;
            }

            .forgot-card {
                padding: 27px 19px;
            }
        }
    </style>
</head>

<body>

    <main class="forgot-page">

        {{-- <div class="brand">UrbanFarming</div> --}}

        {{-- <div class="welcome-text">
            <h1>Selamat<br>Datang</h1>
        </div> --}}

        <div class="forgot-card">

            <h2>Lupa Password?</h2>

            <p class="description">
                Masukkan alamat email Anda. Kami akan mengirimkan
                tautan untuk mengatur ulang password.
            </p>

            @if (session('status'))
                <div class="success-message">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email Anda" value="{{ old('email') }}" required>
                </div>

                <button type="submit" class="btn-reset">
                    Kirim Link Reset
                </button>
            </form>

            <a href="{{ route('login') }}" class="back-login">
                ← Kembali ke Login
            </a>

        </div>

    </main>

</body>

</html>
