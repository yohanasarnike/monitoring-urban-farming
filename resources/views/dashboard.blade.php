<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Urban Farming Monitoring</title>
    <!-- Google Fonts & FontAwesome untuk Icon -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboardUtama.css') }}">
</head>
<style>
    body {
        background-image: url('/img/bg.png');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    .feature-card {
        position: relative;
    }

    .card-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background-color: #ef4444;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 9999px;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
    }

    .estimasi-panen {
        margin-top: 16px;
        padding: 15px;
        background: linear-gradient(135deg,
                #eff8f1,
                #e5f2e9);
        border: 1px solid #d6e9dc;
        border-radius: 12px;
    }

    .estimasi-panen-header {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #2d7559;
        font-size: 13px;
        font-weight: 600;
    }

    .estimasi-panen h4 {
        margin: 10px 0 5px;
        color: #245c45;
        font-size: 21px;
        font-weight: 700;
    }

    .estimasi-panen-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        background: #d5ebdc;
        color: #286b4e;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .estimasi-belum-tersedia {
        margin-top: 10px;
        color: #888;
        font-size: 12px;
    }

    /* Profil & Dropdown Logout */
    .profile-wrapper {
        position: relative;
    }

    .nav-profile {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: #ffffff;
        font-weight: 500;
        font-size: 15px;
        transition: color 0.2s;
        user-select: none;
    }

    .nav-profile:hover {
        color: #95d5b2;
    }

    .nav-profile i {
        font-size: 18px;
    }

    .profile-dropdown {
        display: none;
        position: absolute;
        top: 40px;
        right: 0;
        width: 190px;
        padding: 15px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        z-index: 999;
    }

    .profile-dropdown.show {
        display: block;
    }

    .profile-dropdown .profile-name {
        display: block;
        color: #285f45;
        font-weight: 700;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eeeeee;
    }

    .profile-dropdown form {
        margin: 0;
    }

    .profile-dropdown button {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 5px;
        background: transparent;
        border: none;
        color: #d94343;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .profile-dropdown button:hover {
        color: #a82323;
    }
</style>

<body>


    <!-- Navbar Web -->
    <div class="navbar">
        <h2 style="">🌱 Selamat Datang, {{ Auth::user()->nama ?? Auth::user()->username }}!</h2>
        <div class="nav-links">
            <a href="/dashboard" class="active">Beranda</a>
            <a href="/notifikasi" style="position: relative; display: inline-flex; align-items: center; gap: 6px;">
                <span style="position: relative; display: inline-flex; align-items: center;">
                    <i class="fa-regular fa-bell" style="font-size: 1.15rem;"></i>
                    <span id="nav-notif-badge"
                        style="
                            position: absolute;
                            top: -7px;
                            right: -8px;
                            background-color: #ef4444;
                            color: #ffffff;
                            font-size: 11px;
                            font-weight: 700;
                            min-width: 18px;
                            height: 18px;
                            padding: 0 5px;
                            border-radius: 9999px;
                            display: {{ isset($jumlahNotifBelumDikerjakan) && $jumlahNotifBelumDikerjakan > 0 ? 'flex' : 'none' }};
                            align-items: center;
                            justify-content: center;
                            line-height: 1;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                        ">
                        {{ $jumlahNotifBelumDikerjakan ?? 0 }}
                    </span>
                </span>
                Notifikasi
            </a>
            <div class="profile-wrapper">
                <div class="nav-profile" onclick="toggleProfile()">
                    <i class="fa-regular fa-user"></i>
                    <span>Profil</span>
                    <i class="fa-solid fa-chevron-down" style="font-size: 11px;"></i>
                </div>

                <div class="profile-dropdown" id="profileDropdown">
                    <span class="profile-name">
                        {{ Auth::user()->nama ?? Auth::user()->username }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="main-container">

        <!-- Notifikasi Pesan Sukses dari Form -->
        @if (session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Banner Selamat Datang -->
        <div class="welcome-banner">
            <div class="welcome-text">
                <h1>Kelola Kebun Urban Anda</h1>
                <p>Pantau perkembangan tanaman, jadwalkan perawatan, dan konsultasikan kendala pertanian Anda dengan
                    mudah.</p>
            </div>
        </div>

        <!-- 3 Fitur Utama (Jadwal, Tambah tanaman, Konsultasi) -->
        <div class="features-grid">
            <a href="/jadwal-perawatan" class="feature-card">
                <div class="feature-icon">
                    <i class="fa-regular fa-calendar-days"></i>
                </div>
                <h3>Jadwal Perawatan</h3>
                <p>Kelola jadwal penyiraman, pemupukan, dan pemantauan harian tanaman.</p>
            </a>

            <a href="/tanaman/tambah" class="feature-card">
                <div class="feature-icon">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <h3>Tambah Tanaman</h3>
                <p>Tambahkan data tanaman baru, mulai dari jenis tanaman, tanggal tanam, hingga lokasi penanaman.</p>
            </a>

            <a href="/konsultasi" class="feature-card">
                <span id="konsultasi-card-badge" class="card-badge"
                    style="display: {{ !empty($konsultasiNotifIds) ? 'inline-block' : 'none' }};">
                    Balasan Baru
                </span>
                <div class="feature-icon">
                    <i class="fa-regular fa-comments"></i>
                </div>
                <h3>Konsultasi</h3>
                <p>Diskusikan kendala pertumbuhan tanaman Anda dengan ahli pertanian.</p>
            </a>
        </div>


        <!-- Bagian Daftar Tanaman Aktif -->
        <h3 class="section-title">Tanaman Aktif Anda</h3>

        <div class="plant-grid">
            @forelse($tanamanAktif as $tanaman)
                <div class="plant-card">
                    <!-- Icon / Ilustrasi Tanaman Sederhana -->
                    <div class="plant-visual">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <div class="plant-info">
                        <h4>{{ $tanaman->jenis_bibit }}</h4>

                        <p>
                            <strong>Lahan:</strong> {{ $tanaman->jenis_lahan }}
                        </p>

                        <p>
                            <strong>Lokasi:</strong> {{ $tanaman->lokasi_tanam }}
                        </p>

                        <p class="tanggal-tanam">
                            <i class="fa-regular fa-calendar"></i>
                            Tgl Tanam:
                            {{ \Carbon\Carbon::parse($tanaman->tanggal_tanam)->format('d-m-Y') }}
                        </p>

                        <!-- Estimasi Panen -->
                        <div class="estimasi-panen">

                            <div class="estimasi-panen-header">
                                <i class="fa-solid fa-calendar-check"></i>
                                <span>Estimasi Panen</span>
                            </div>

                            @if ($tanaman->estimasi_panen)
                                <h4>
                                    {{ $tanaman->estimasi_panen->format('d-m-Y') }}
                                </h4>

                                <span class="estimasi-panen-status">
                                    {{ $tanaman->status_estimasi_panen }}
                                </span>
                            @else
                                <p class="estimasi-belum-tersedia">
                                    Data usia panen belum tersedia.
                                </p>
                            @endif

                        </div>
                    </div>
                </div>
            @empty
                <div
                    style="grid-column: span 3; background: white; padding: 30px; text-align: center; border-radius: 12px; color: #666;">
                    <i class="fa-solid fa-seedling" style="font-size: 36px; color: #ccc; margin-bottom: 10px;"></i>
                    <p>Belum ada tanaman aktif. Yuk, mulai input data tanaman pertamamu!</p>
                    <br>
                    <a href="/tanaman/tambah" class="btn-tambah" style="display: inline-block;">Input Tanaman
                        Sekarang</a>
                </div>
            @endforelse
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const notifIds = @json($notifIds ?? []);
            const konsultasiIds = @json($konsultasiNotifIds ?? []);

            const unreadNotifs = notifIds.filter(id => !localStorage.getItem('notif_read_' + id));
            const navBadge = document.getElementById('nav-notif-badge');
            if (navBadge) {
                if (unreadNotifs.length > 0) {
                    navBadge.textContent = unreadNotifs.length;
                    navBadge.style.display = 'flex';
                } else {
                    navBadge.style.display = 'none';
                }
            }

            const unreadKonsultasi = konsultasiIds.filter(id => !localStorage.getItem('notif_read_' + id));
            const cardBadge = document.getElementById('konsultasi-card-badge');
            if (cardBadge) {
                if (unreadKonsultasi.length > 0) {
                    cardBadge.textContent = unreadKonsultasi.length + ' Balasan Baru';
                    cardBadge.style.display = 'inline-block';
                } else {
                    cardBadge.style.display = 'none';
                }
            }
        });

        function toggleProfile() {
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) {
                dropdown.classList.toggle('show');
            }
        }

        document.addEventListener('click', function(event) {
            const profile = document.querySelector('.profile-wrapper');
            const dropdown = document.getElementById('profileDropdown');

            if (profile && dropdown && !profile.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });
    </script>

</body>

</html>
