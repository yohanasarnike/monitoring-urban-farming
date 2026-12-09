<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Urban Farming</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: #1f2937;
            margin: 0;
            padding: 32px 56px;
            min-height: 100vh;
        }

        .notif-header {
            display: flex;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .notif-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .back-btn {
            color: #065f46;
            font-size: 22px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            transition: background-color 0.2s ease;
        }

        .back-btn:hover {
            background-color: #ecfdf5;
        }

        .notif-title {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
            margin: 0;
            line-height: 1.2;
        }

        .notif-summary {
            font-size: 14px;
            color: #4b5563;
            margin: 20px 0 28px;
        }

        .notif-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 48px;
            margin-top: 16px;
        }

        .notif-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 18px;
        }

        .notif-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .notif-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 16px;
            text-decoration: none;
            color: #374151;
            transition: background-color 0.2s ease;
        }

        .notif-item:hover {
            background-color: #ecfdf5;
        }

        .notif-item.is-read {
            padding-left: 26px;
        }

        .red-dot {
            width: 10px;
            height: 10px;
            min-width: 10px;
            background-color: #ef4444;
            border-radius: 9999px;
        }

        .notif-icon-box {
            width: 44px;
            height: 44px;
            min-width: 44px;
            background-color: #d1fae5;
            color: #047857;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .notif-text {
            font-size: 14px;
            color: #4b5563;
            line-height: 1.45;
            margin: 0;
        }

        .notif-label {
            font-weight: 700;
            color: #111827;
        }

        .notif-time {
            color: #9ca3af;
            font-size: 13px;
        }

        .notif-empty {
            font-size: 14px;
            color: #9ca3af;
            font-style: italic;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .notif-title {
                font-size: 24px;
            }

            .notif-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }
    </style>
</head>
<body>

    <div>
        <!-- Header dengan Tombol Kembali ke Dashboard -->
        <div class="notif-header">
            <div class="notif-header-left">
                <a href="{{ !empty($isAdmin) ? route('admin.dashboard') : route('dashboard') }}" class="back-btn" title="Kembali ke Dashboard">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
                <h1 class="notif-title">Notifikasi</h1>
            </div>
        </div>

        <p class="notif-summary">
            @if(!empty($isAdmin))
                @if(isset($jumlahNotifBelumDikerjakan) && $jumlahNotifBelumDikerjakan > 0)
                    Kamu memiliki <span id="unread-count" class="font-bold text-gray-900">{{ $jumlahNotifBelumDikerjakan }} Konsultasi Masuk</span> yang belum ditangani.
                @else
                    Tidak ada konsultasi masuk yang perlu ditangani saat ini.
                @endif
            @else
                @if(isset($jumlahNotifBelumDikerjakan) && $jumlahNotifBelumDikerjakan > 0)
                    Kamu memiliki <span id="unread-count" class="font-bold text-gray-900">{{ $jumlahNotifBelumDikerjakan }} Notifikasi</span> terbaru hari ini
                @else
                    Tidak ada notifikasi baru hari ini.
                @endif
            @endif
        </p>

        <!-- Layout Grid 2 Kolom -->
        <div class="notif-grid">
            <!-- Hari ini -->
            <div>
                <h2 class="notif-section-title">Hari ini</h2>

                <div class="notif-list">
                    @forelse($hariIni as $item)
                    <a href="{{ $item['url'] ?? '/jadwal-perawatan' }}" data-notif-id="{{ $item['id'] }}" onclick="markAsRead(this)" class="notif-item {{ (!isset($item['unread']) || !empty($item['unread'])) ? '' : 'is-read' }}">
                        @if(!isset($item['unread']) || !empty($item['unread']))
                            <span class="red-dot"></span>
                        @endif
                        <div class="notif-icon-box">
                            @if(($item['tipe'] ?? '') === 'konsultasi')
                                <i class="fa-regular fa-comments"></i>
                            @else
                                <i class="fa-solid fa-seedling"></i>
                            @endif
                        </div>
                        <p class="notif-text">
                            <span class="notif-label">{{ $item['label'] ?? 'Info Tanaman' }}</span>
                            {{ $item['pesan'] }}
                            <span class="notif-time">- {{ $item['waktu'] }}</span>
                        </p>
                    </a>
                    @empty
                    <p class="notif-empty">{{ !empty($isAdmin) ? 'Belum ada konsultasi masuk hari ini.' : 'Belum ada jadwal perawatan atau notifikasi untuk tanamanmu hari ini.' }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Minggu ini -->
            <div>
                <h2 class="notif-section-title">{{ !empty($isAdmin) ? 'Sebelumnya' : 'Minggu ini' }}</h2>

                <div class="notif-list">
                    @forelse($mingguIni as $item)
                    <a href="{{ $item['url'] ?? '/jadwal-perawatan' }}" data-notif-id="{{ $item['id'] }}" onclick="markAsRead(this)" class="notif-item {{ !empty($item['unread']) ? '' : 'is-read' }}">
                        @if(!empty($item['unread']))
                            <span class="red-dot"></span>
                        @endif
                        <div class="notif-icon-box">
                            @if(($item['tipe'] ?? '') === 'konsultasi')
                                <i class="fa-regular fa-comments"></i>
                            @else
                                <i class="fa-solid fa-seedling"></i>
                            @endif
                        </div>
                        <p class="notif-text">
                            <span class="notif-label">{{ $item['label'] ?? 'Info Tanaman' }}</span>
                            {{ $item['pesan'] }}
                            <span class="notif-time">- {{ $item['waktu'] }}</span>
                        </p>
                    </a>
                    @empty
                    <p class="notif-empty">{{ !empty($isAdmin) ? 'Tidak ada konsultasi masuk lainnya yang menunggu.' : 'Tidak ada jadwal perawatan lainnya di minggu ini.' }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            updateReadStatus();
        });

        function updateReadStatus() {
            document.querySelectorAll('a[data-notif-id]').forEach(item => {
                const notifId = item.getAttribute('data-notif-id');
                const dot = item.querySelector('.red-dot');
                if (localStorage.getItem('notif_read_' + notifId)) {
                    if (dot) dot.style.display = 'none';
                    item.classList.add('is-read');
                }
            });

            const unreadCountEl = document.getElementById('unread-count');
            if (unreadCountEl) {
                const visibleDots = Array.from(document.querySelectorAll('.red-dot'))
                    .filter(dot => dot.style.display !== 'none').length;
                const isAdmin = @json(!empty($isAdmin));
                unreadCountEl.textContent = visibleDots + (isAdmin ? ' Konsultasi Masuk' : ' Notifikasi');
            }
        }

        function markAsRead(element) {
            const notifId = element.getAttribute('data-notif-id');
            if (notifId) {
                localStorage.setItem('notif_read_' + notifId, 'true');
            }
        }
    </script>

</body>
</html>