<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Urban Farming</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Background zoom & pan perlahan (efek bernapas / hidup) */
        @keyframes slowZoom {
            0% {
                transform: scale(1) translate3d(0, 0, 0);
            }
            50% {
                transform: scale(1.08) translate3d(-1%, -1%, 0);
            }
            100% {
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        .bg-animate {
            animation: slowZoom 22s ease-in-out infinite;
        }

        /* Animasi masuk bertahap dari bawah */
        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(24px) scale(0.98);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .reveal-1 {
            opacity: 0;
            animation: fadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.1s forwards;
        }

        .reveal-2 {
            opacity: 0;
            animation: fadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.28s forwards;
        }

        .reveal-3 {
            opacity: 0;
            animation: fadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.45s forwards;
        }

        .reveal-4 {
            opacity: 0;
            animation: fadeUp 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.65s forwards;
        }

        /* Melayang lembut untuk badge atas */
        @keyframes gentleFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        .float-badge {
            animation: gentleFloat 3.6s ease-in-out infinite;
        }

        /* Cahaya ambient hijau melayang di latar */
        @keyframes orbDrift {
            0%, 100% {
                transform: translate(0, 0) scale(1);
                opacity: 0.25;
            }
            50% {
                transform: translate(25px, -30px) scale(1.15);
                opacity: 0.42;
            }
        }

        .ambient-orb {
            animation: orbDrift 9s ease-in-out infinite;
        }

        .ambient-orb-delay {
            animation: orbDrift 11s ease-in-out 2.5s infinite reverse;
        }

        /* Partikel kunang-kunang / daun cahaya halus */
        @keyframes particleRise {
            0% {
                transform: translateY(0) scale(0.8);
                opacity: 0;
            }
            20% {
                opacity: 0.55;
            }
            80% {
                opacity: 0.35;
            }
            100% {
                transform: translateY(-110vh) scale(1.2);
                opacity: 0;
            }
        }

        .particle {
            position: absolute;
            bottom: -20px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(190, 242, 100, 0.85) 0%, rgba(190, 242, 100, 0) 70%);
            pointer-events: none;
            animation: particleRise linear infinite;
        }

        /* Kilau lembut pada tombol Get Started */
        @keyframes pulseRing {
            0%, 100% {
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35), 0 0 0 0 rgba(190, 242, 100, 0.32);
            }
            50% {
                box-shadow: 0 16px 36px rgba(0, 0, 0, 0.4), 0 0 0 10px rgba(190, 242, 100, 0);
            }
        }

        .btn-start {
            position: relative;
            overflow: hidden;
            animation: pulseRing 2.8s ease-in-out infinite;
        }

        .btn-start::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.28), transparent);
            transition: left 0.65s ease;
        }

        .btn-start:hover::before {
            left: 140%;
        }

        .btn-start:hover .btn-arrow {
            transform: translateX(5px);
        }

        /* Transisi keluar halus saat klik Get Started */
        .page-curtain {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 55%, #52b788 100%);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.42s cubic-bezier(0.22, 1, 0.36, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: #ffffff;
        }

        .page-curtain.active {
            opacity: 1;
            pointer-events: auto;
        }

        @keyframes sproutPop {
            0% {
                transform: scale(0.7) translateY(8px);
                opacity: 0;
            }
            100% {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        .page-curtain.active .curtain-content {
            animation: sproutPop 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>
</head>
<body class="w-screen h-screen m-0 p-0 overflow-hidden relative flex flex-col justify-between items-center text-center bg-[#042f14]">

    <!-- Background Gambar Tanaman Aesthetic dengan Animasi Zoom Halus -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=1920&auto=format&fit=crop"
             alt="Urban Farming Plant Background"
             class="w-full h-full object-cover bg-animate">

        <!-- Overlay Gradasi Warna Hijau Tua -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#042f14]/80 via-[#042f14]/60 to-[#042f14]/90 backdrop-blur-[1px]"></div>

        <!-- Cahaya Ambient Halus -->
        <div class="ambient-orb absolute -top-20 -left-16 w-80 h-80 rounded-full bg-lime-400/20 blur-3xl"></div>
        <div class="ambient-orb-delay absolute -bottom-24 -right-16 w-96 h-96 rounded-full bg-emerald-400/20 blur-3xl"></div>

        <!-- Partikel Cahaya Naik Perlahan -->
        <span class="particle w-2.5 h-2.5 left-[12%]" style="animation-duration: 12s; animation-delay: 0s;"></span>
        <span class="particle w-2 h-2 left-[28%]" style="animation-duration: 15s; animation-delay: 3s;"></span>
        <span class="particle w-3 h-3 left-[52%]" style="animation-duration: 13s; animation-delay: 1.5s;"></span>
        <span class="particle w-2 h-2 left-[74%]" style="animation-duration: 16s; animation-delay: 4.5s;"></span>
        <span class="particle w-2.5 h-2.5 left-[88%]" style="animation-duration: 14s; animation-delay: 2s;"></span>
    </div>

    <!-- Spacer Atas -->
    <div class="relative z-10 pt-10"></div>

    <!-- Content Utama: Teks Selamat Datang dengan Animasi Bertahap -->
    <div class="relative z-10 max-w-3xl px-6 my-auto">
        <div class="reveal-1 inline-block mb-5">
            <span class="float-badge bg-lime-400/20 text-lime-300 border border-lime-400/35 text-xs md:text-sm font-semibold px-4 py-1.5 rounded-full inline-flex items-center gap-2 shadow-sm tracking-wide backdrop-blur-sm">
                <span>🌱</span>
                <span>Layanan Tanya Pakar</span>
            </span>
        </div>

        <h1 class="reveal-2 text-white font-bold text-3xl md:text-6xl leading-tight tracking-wide drop-shadow-lg">
            Selamat datang di<br>
            <span class="text-lime-300 inline-block mt-1">Konsultasi Urban Farming</span>
        </h1>

        <p class="reveal-3 text-emerald-100 text-sm md:text-lg mt-4 max-w-xl mx-auto font-light leading-relaxed drop-shadow">
            Solusi praktis perawatan tanaman, penanganan hama, dan pemupukan kebun rumah kamu.
        </p>
    </div>

    <!-- Tombol Get Started di Bawah -->
    <div class="relative z-10 w-full max-w-md pb-16 md:pb-20 px-8 reveal-4">
        <a href="/konsultasi/chat"
           id="getStartedBtn"
           class="btn-start flex items-center justify-center gap-3 w-full py-4 border-2 border-white bg-white/10 backdrop-blur-md text-white rounded-full font-bold text-xl md:text-2xl hover:bg-white hover:text-[#042f14] transition-all duration-300 shadow-2xl transform hover:-translate-y-1 active:scale-95">
            <span>Get Started</span>
            <i class="fa-solid fa-arrow-right text-lg md:text-xl btn-arrow transition-transform duration-300"></i>
        </a>
    </div>

    <!-- Tirai Transisi Halus Menuju Ruang Chat -->
    <div id="pageCurtain" class="page-curtain">
        <div class="curtain-content flex flex-col items-center gap-3">
            <div class="w-16 h-16 rounded-full bg-white/15 border border-white/30 flex items-center justify-center text-3xl shadow-lg">
                <i class="fa-solid fa-seedling text-lime-200 animate-bounce"></i>
            </div>
            <p class="text-sm md:text-base font-medium tracking-wide text-emerald-50">
                Membuka ruang konsultasi...
            </p>
        </div>
    </div>

    <script>
        document.getElementById('getStartedBtn').addEventListener('click', function (e) {
            e.preventDefault();
            const targetUrl = this.getAttribute('href');
            sessionStorage.setItem('enter_chat_anim', '1');
            document.getElementById('pageCurtain').classList.add('active');
            setTimeout(function () {
                window.location.href = targetUrl;
            }, 380);
        });
    </script>

</body>
</html>
