<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Admin - Urban Farming</title>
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

        .notif-summary strong {
            color: #111827;
            font-weight: 700;
        }

        .notif-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 48px;
            margin-top: 16px;
        }

        .notif-col {
            min-width: 0;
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
            min-width: 0;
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
            flex: 1;
            min-width: 0;
            font-size: 14px;
            color: #4b5563;
            line-height: 1.45;
            margin: 0;
            overflow-wrap: anywhere;
            word-break: break-word;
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
        <div class="notif-header">
            <div class="notif-header-left">
                <a href="{{ route('admin.dashboard') }}" class="back-btn" title="Kembali ke Dashboard Admin">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
                <h1 class="notif-title">Notifikasi</h1>
            </div>
        </div>

        <p class="notif-summary">
            @if(isset($jumlahNotifBaru) && $jumlahNotifBaru > 0)
                Kamu memiliki <strong>{{ $jumlahNotifBaru }} Notifikasi</strong> konsultasi baru hari ini
            @else
                Tidak ada notifikasi konsultasi baru hari ini.
            @endif
        </p>

        <div class="notif-grid">
            <div class="notif-col">
                <h2 class="notif-section-title">Hari ini</h2>

                <div class="notif-list">
                    @forelse($hariIni as $item)
                    <a href="{{ $item['url'] }}" class="notif-item {{ $item['belum_dibalas'] ? '' : 'is-read' }}">
                        @if($item['belum_dibalas'])
                            <span class="red-dot"></span>
                        @endif
                        <div class="notif-icon-box">
                            <i class="fa-regular fa-comments"></i>
                        </div>
                        <p class="notif-text">
                            <span class="notif-label">{{ $item['nama'] }}</span>
                            {{ $item['pesan'] }}
                            <span class="notif-time">- {{ $item['waktu'] }}</span>
                        </p>
                    </a>
                    @empty
                    <p class="notif-empty">Belum ada pesan konsultasi masuk hari ini.</p>
                    @endforelse
                </div>
            </div>

            <div class="notif-col">
                <h2 class="notif-section-title">Minggu ini</h2>

                <div class="notif-list">
                    @forelse($mingguIni as $item)
                    <a href="{{ $item['url'] }}" class="notif-item {{ $item['belum_dibalas'] ? '' : 'is-read' }}">
                        @if($item['belum_dibalas'])
                            <span class="red-dot"></span>
                        @endif
                        <div class="notif-icon-box">
                            <i class="fa-regular fa-comments"></i>
                        </div>
                        <p class="notif-text">
                            <span class="notif-label">{{ $item['nama'] }}</span>
                            {{ $item['pesan'] }}
                            <span class="notif-time">- {{ $item['waktu'] }}</span>
                        </p>
                    </a>
                    @empty
                    <p class="notif-empty">Tidak ada pesan konsultasi lainnya di minggu ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</body>
</html>