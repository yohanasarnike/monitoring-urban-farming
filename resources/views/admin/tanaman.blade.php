
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Tanaman | UrbanFarming</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=EB+Garamond:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-image: url('/img/bg.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 35px;
        }

        .page-header {
            position: relative;
            background: linear-gradient(120deg, #2d7054, #4db68c);
            border-radius: 18px;
            padding: 25px 30px;
            color: white;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .header-main {
            display: flex;
            align-items: center;
            gap: 18px;
            position: relative;
            z-index: 2;
        }

        .back-button {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, .3);
            background: rgba(255, 255, 255, .17);
            color: white;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            text-decoration: none;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, .3);
        }

        .header-content h1 {
            font-size: 32px;
            margin-bottom: 4px;
            font-weight: 500;
            line-height: 1.25;
        }

        .header-content p {
            font-size: 13px;
            font-weight: 400;
            line-height: 1.5;
        }

        .page-header::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            right: -45px;
            top: -80px;
        }

        .alert-success,
        .alert-error {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .alert-success {
            color: #27633e;
            background: #e8f5eb;
            border: 1px solid #c9e6d0;
        }

        .alert-error {
            color: #a52c2c;
            background: #fdeaea;
            border: 1px solid #f3cccc;
        }

        .profile-card {
            background: white;
            width: 100%;
            max-width: 400px;
            margin: 0 auto 30px;
            padding: 18px 20px;
            border-radius: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(40, 93, 50, 0.05);
        }

        .profile-avatar {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #e2f2e6;
            color: #2d7054;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 800;
        }

        .profile-info h2 {
            font-size: 17px;
            color: #285d32;
        }

        .section-heading {
            width: 100%;
            max-width: 850px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .section-heading h2 {
            font-size: 20px;
            color: #285d32;
            font-weight: 800;
        }

        .plant-count {
            background: #e2f2e6;
            color: #2d7054;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .plant-selector-wrap {
            width: 100%;
            max-width: 850px;
            margin: 0 auto 20px;
            background: white;
            border: 1px solid #e2ebe1;
            border-radius: 15px;
            padding: 18px 20px;
            box-shadow: 0 4px 15px rgba(40, 93, 50, 0.04);
        }

        .plant-selector-label {
            display: block;
            color: #285d32;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .plant-selector {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbdccb;
            border-radius: 10px;
            background: #f8fbf6;
            color: #294c37;
            font-size: 14px;
            font-weight: 700;
            outline: none;
            cursor: pointer;
        }

        .plant-selector:focus {
            border-color: #398568;
            background: white;
            box-shadow: 0 0 0 3px rgba(57, 133, 104, 0.1);
        }

        .selection-message {
            width: 100%;
            max-width: 850px;
            margin: 0 auto 20px;
            padding: 18px;
            background: #e8f5eb;
            border: 1px solid #c9e6d0;
            border-radius: 12px;
            color: #397052;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
        }

        .plant-list {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .plant-card {
            background: #e7f4dc;
            border: 1px solid #9ebd80;
            border-radius: 17px;
            padding: 20px;
        }

        .plant-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .plant-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            min-width: 0;
        }

        .plant-image {
            width: 85px;
            height: 85px;
            min-width: 85px;
            border-radius: 15px;
            background: #d8eacb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .plant-image span {
            font-size: 39px;
            line-height: 1;
        }

        .plant-details {
            min-width: 0;
        }

        .plant-details h3 {
            color: #477b32;
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .plant-subtitle,
        .plant-date {
            color: #64864b;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .plant-right {
            min-width: 115px;
            padding-left: 20px;
            border-left: 1px solid #c9dcb9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 7px;
        }

        .plant-age {
            color: #477b32;
            font-size: 34px;
            font-weight: 800;
            line-height: 1;
        }

        .plant-age-label {
            color: #64864b;
            font-size: 11px;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-baik { background: #dcfce7; color: #15803d; }
        .status-cukup { background: #dbeafe; color: #1d4ed8; }
        .status-perhatian { background: #fef3c7; color: #d97706; }
        .status-kurang { background: #fee2e2; color: #dc2626; }
        .status-panen { background: #bbf7d0; color: #166534; }
        .status-default { background: #eeeeee; color: #666666; }

        .growth-section {
            width: 100%;
            margin: 0 auto;
        }

        .growth-section h3 {
            text-align: center;
            color: #31536b;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        /* DROPDOWN MINGGU */
        .week-group {
            background: #f5faef;
            border: 1px solid #d7e7cc;
            border-radius: 13px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .week-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 15px;
            cursor: pointer;
            list-style: none;
            transition: background .2s;
        }

        .week-heading::-webkit-details-marker {
            display: none;
        }

        .week-heading:hover {
            background: #edf6e7;
        }

        .week-heading h4 {
            color: #285d32;
            font-size: 15px;
            font-weight: 800;
        }

        .week-heading-left {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .week-count {
            background: #e2f2e6;
            color: #397f66;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
        }

        .week-arrow {
            color: #397f66;
            font-size: 14px;
            transition: transform .25s ease;
            margin-left: 5px;
        }

        .week-group[open] .week-arrow {
            transform: rotate(180deg);
        }

        .week-group[open] .week-heading {
            border-bottom: 1px solid #dce9d4;
        }

        .week-content {
            padding: 12px 15px 15px;
        }

        .measurement-card {
            background: white;
            border: 1px solid #e3ebdf;
            border-radius: 11px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .measurement-card:last-child {
            margin-bottom: 0;
        }

        .measurement-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px;
        }

        .measurement-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .measurement-title {
            color: #315b40;
            font-size: 13px;
            font-weight: 800;
        }

        .measurement-date {
            color: #87958a;
            font-size: 11px;
        }

        .measurement-result {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .measurement-height {
            color: #315b40;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .btn-detail {
            border: none;
            background: #e5f2e6;
            color: #397f66;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #d4e9d7;
        }

        .btn-detail .arrow {
            display: inline-block;
            margin-left: 4px;
            transition: transform .2s;
        }

        .btn-detail.active .arrow {
            transform: rotate(180deg);
        }

        .measurement-detail {
            display: none;
            padding: 15px;
            background: #f5f9f2;
            border-top: 1px solid #e3ebdf;
        }

        .measurement-detail.show {
            display: block;
        }

        .detail-content {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 12px;
            background: white;
            border: 1px solid #e3ebdf;
            border-radius: 9px;
            min-width: 0;
        }

        .detail-item strong,
        .detail-item label {
            color: #315b40;
            font-size: 12px;
            font-weight: 800;
        }

        .detail-item span {
            color: #64816b;
            font-size: 13px;
        }

        .detail-item select,
        .detail-item textarea {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #cbdccb;
            border-radius: 7px;
            font-size: 12px;
            outline: none;
            background: #fbfdf9;
            color: #315b40;
        }

        .detail-item textarea {
            resize: vertical;
        }

        .save-wrapper {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
        }

        .btn-save {
            border: none;
            background: #2d7054;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #245b43;
        }

        .empty-growth {
            color: #87958a !important;
            padding: 20px !important;
            text-align: center !important;
        }

        .empty-state {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            border-radius: 18px;
            padding: 40px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .empty-state h3 {
            color: #285d32;
            margin-bottom: 6px;
        }

        .empty-state p {
            color: #87958a;
            font-size: 13px;
        }

        @media screen and (max-width: 1024px) {
            .container {
                padding: 22px 28px;
            }

            .plant-card {
                padding: 18px;
            }
        }

        @media screen and (max-width: 700px) {
            .container {
                padding: 18px 14px;
            }

            .page-header {
                padding: 20px;
            }

            .header-content h1 {
                font-size: 22px;
            }

            .header-content p {
                font-size: 11px;
            }

            .plant-card {
                padding: 15px;
            }

            .plant-selector-wrap {
                padding: 15px;
            }

            .plant-selector {
                font-size: 13px;
            }

            .plant-summary {
                gap: 15px;
            }

            .plant-left {
                gap: 11px;
            }

            .plant-image {
                width: 62px;
                height: 62px;
                min-width: 62px;
                border-radius: 12px;
            }

            .plant-image span {
                font-size: 30px;
            }

            .plant-details h3 {
                font-size: 17px;
            }

            .plant-subtitle,
            .plant-date {
                font-size: 10px;
            }

            .plant-right {
                min-width: 80px;
                padding-left: 12px;
                gap: 6px;
            }

            .plant-age {
                font-size: 27px;
            }

            .plant-age-label {
                font-size: 10px;
            }

            .status-badge {
                padding: 5px 8px;
                font-size: 9px;
            }

            .week-heading {
                padding: 13px 11px;
            }

            .week-heading h4 {
                font-size: 13px;
            }

            .week-count {
                font-size: 10px;
                padding: 5px 8px;
            }

            .week-content {
                padding: 10px;
            }

            .measurement-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .measurement-result {
                width: 100%;
                justify-content: space-between;
            }

            .measurement-detail {
                padding: 11px;
            }

            .detail-content {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .save-wrapper {
                grid-column: 1 / -1;
            }

            .btn-save {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="page-header">
        <div class="header-main">
            <a href="{{ route('admin.monitoring') }}" class="back-button">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <div class="header-content">
                <h1>Detail Monitoring</h1>
                <p>Pantau perkembangan tanaman pengguna UrbanFarming.</p>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="profile-card">
        <div class="profile-avatar">
            {{ strtoupper(substr($pengguna->username, 0, 1)) }}
        </div>

        <div class="profile-info">
            <h2>{{ $pengguna->username }}</h2>
        </div>
    </div>

    <div class="section-heading">
        <h2>Tanaman Pengguna</h2>
        <span class="plant-count">{{ $tanaman->count() }} Tanaman</span>
    </div>

    @if ($tanaman->count() > 0)

        @if ($tanaman->count() > 1)
            <div class="plant-selector-wrap">
                <label for="plantSelector" class="plant-selector-label">
                    Pilih Tanaman yang Ingin Dipantau
                </label>

                <select id="plantSelector" class="plant-selector">
                    <option value="">-- Tanaman yang akan dipantau --</option>

                    @foreach ($tanaman as $item)
                        <option value="{{ $item->id_tanaman_ditanam }}">
                            {{ $item->jenis_bibit }}
                            — {{ $item->jenis_lahan ?? 'Jenis lahan belum ditentukan' }}
                            —
                            {{ $item->tanggal_tanam
                                ? \Carbon\Carbon::parse($item->tanggal_tanam)->format('d M Y')
                                : 'Tanggal belum tersedia' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="selectionMessage" class="selection-message">
                🌱 Silakan pilih tanaman yang ingin kamu lihat terlebih dahulu.
            </div>
        @endif

        <div class="plant-list">

            @foreach ($tanaman as $item)

                @php
                    $latestPerkembangan = $item->perkembangan
                        ->sortBy(fn ($p) => ($p->tanggal ?? '') . ' ' . ($p->waktu ?? '') . ' ' . str_pad((string) $p->id_jadwal, 10, '0', STR_PAD_LEFT))
                        ->last();

                    $kondisiTerbaru = strtolower(trim($latestPerkembangan->kondisi ?? ''));

                    $statusClassTerbaru = match ($kondisiTerbaru) {
                        'baik' => 'status-baik',
                        'cukup baik' => 'status-cukup',
                        'perlu perhatian' => 'status-perhatian',
                        'kurang baik' => 'status-kurang',
                        'siap panen' => 'status-panen',
                        default => 'status-default',
                    };

                    $umurTanaman = $item->tanggal_tanam
                        ? \Carbon\Carbon::parse($item->tanggal_tanam)
                            ->startOfDay()
                            ->diffInDays(\Carbon\Carbon::today())
                        : null;
                @endphp

                <div class="plant-card"
                    data-plant-id="{{ $item->id_tanaman_ditanam }}"
                    @if ($tanaman->count() > 1) hidden @endif>

                    <div class="plant-summary">

                        <div class="plant-left">
                            <div class="plant-image">
                                <span>🌱</span>
                            </div>

                            <div class="plant-details">
                                <h3>{{ $item->jenis_bibit }}</h3>

                                <p class="plant-subtitle">
                                    {{ $item->jenis_lahan ?? 'Jenis lahan belum ditentukan' }}
                                </p>

                                <p class="plant-date">
                                    Ditanam:
                                    {{ $item->tanggal_tanam
                                        ? \Carbon\Carbon::parse($item->tanggal_tanam)->format('d M Y')
                                        : '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="plant-right">
                            <div class="plant-age">{{ $umurTanaman ?? '-' }}</div>
                            <div class="plant-age-label">Hari</div>

                            <span class="status-badge {{ $statusClassTerbaru }}">
                                {{ $latestPerkembangan->kondisi ?? 'Belum Dicek' }}
                            </span>
                        </div>

                    </div>

                    <div class="growth-section">

                        <h3>🌱 Riwayat Perkembangan Tanaman</h3>

                        @forelse ($item->perkembangan->groupBy('minggu') as $minggu => $catatanMingguan)

                            {{-- DROPDOWN SETIAP MINGGU --}}
                            <details class="week-group">

                                <summary class="week-heading">

                                    <div class="week-heading-left">
                                        <h4>
                                            <i class="fa-solid fa-calendar-week"></i>
                                            Minggu {{ $minggu }}
                                        </h4>
                                    </div>

                                    <div class="week-heading-left">
                                        <span class="week-count">
                                            {{ $catatanMingguan->count() }} Pengukuran
                                        </span>

                                        <i class="fa-solid fa-chevron-down week-arrow"></i>
                                    </div>

                                </summary>

                                <div class="week-content">

                                    @foreach ($catatanMingguan as $index => $perkembangan)

                                        @php
                                            $kondisi = strtolower(trim($perkembangan->kondisi ?? ''));

                                            $statusClass = match ($kondisi) {
                                                'baik' => 'status-baik',
                                                'cukup baik' => 'status-cukup',
                                                'perlu perhatian' => 'status-perhatian',
                                                'kurang baik' => 'status-kurang',
                                                'siap panen' => 'status-panen',
                                                default => 'status-default',
                                            };

                                            $detailId = 'detail-' . $perkembangan->id_jadwal;
                                        @endphp

                                        <div class="measurement-card">

                                            <div class="measurement-header">

                                                <div class="measurement-info">

                                                    <span class="measurement-title">
                                                        Pengukuran {{ $index + 1 }}
                                                    </span>

                                                    <span class="measurement-date">
                                                        <i class="fa-regular fa-calendar"></i>

                                                        {{ $perkembangan->tanggal
                                                            ? \Carbon\Carbon::parse($perkembangan->tanggal)->format('d M Y')
                                                            : '-' }}

                                                        @if (!empty($perkembangan->waktu) && $perkembangan->waktu != '-')
                                                            • {{ $perkembangan->waktu }}
                                                        @endif
                                                    </span>

                                                    <span class="status-badge {{ $statusClass }}">
                                                        {{ $perkembangan->kondisi ?: 'Belum Dicek' }}
                                                    </span>

                                                </div>

                                                <div class="measurement-result">

                                                    <span class="measurement-height">
                                                        {{ $perkembangan->tinggi_tanaman ?? '-' }} cm
                                                    </span>

                                                    <button type="button" class="btn-detail"
                                                        onclick="toggleMeasurement('{{ $detailId }}', this)">
                                                        Lihat Detail
                                                        <span class="arrow">▼</span>
                                                    </button>

                                                </div>
                                            </div>

                                            <div id="{{ $detailId }}" class="measurement-detail">

                                                <form class="admin-edit-form"
                                                    action="{{ route('admin.perawatan.update', $perkembangan->id_jadwal) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('PUT')

                                                    <div class="detail-content">

                                                        <div class="detail-item">
                                                            <strong>Tinggi Tanaman</strong>
                                                            <span>{{ $perkembangan->tinggi_tanaman ?? '-' }} cm</span>
                                                        </div>

                                                        <div class="detail-item">
                                                            <strong>Suhu</strong>
                                                            <span>{{ $perkembangan->suhu ?? '-' }} °C</span>
                                                        </div>

                                                        <div class="detail-item">
                                                            <strong>pH Tanah</strong>
                                                            <span>{{ $perkembangan->ph ?? '-' }}</span>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label for="kondisi-{{ $perkembangan->id_jadwal }}">
                                                                Kondisi Tanaman
                                                            </label>

                                                            <select id="kondisi-{{ $perkembangan->id_jadwal }}"
                                                                name="kondisi" required>

                                                                <option value="" disabled
                                                                    {{ !in_array($perkembangan->kondisi, ['Baik', 'Cukup Baik', 'Perlu Perhatian', 'Kurang Baik', 'Siap Panen']) ? 'selected' : '' }}>
                                                                    Pilih Kondisi Tanaman
                                                                </option>

                                                                @foreach (['Baik', 'Cukup Baik', 'Perlu Perhatian', 'Kurang Baik', 'Siap Panen'] as $pilihan)
                                                                    <option value="{{ $pilihan }}"
                                                                        {{ $perkembangan->kondisi == $pilihan ? 'selected' : '' }}>
                                                                        {{ $pilihan }}
                                                                    </option>
                                                                @endforeach

                                                            </select>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label for="keterangan-{{ $perkembangan->id_jadwal }}">
                                                                Catatan Perawatan
                                                            </label>

                                                            <textarea
                                                                id="keterangan-{{ $perkembangan->id_jadwal }}"
                                                                name="keterangan"
                                                                rows="2"
                                                                placeholder="Berikan catatan atau saran perawatan...">{{ $perkembangan->keterangan }}</textarea>
                                                        </div>

                                                        <div class="detail-item">
                                                            <strong>Terakhir Diperbarui</strong>

                                                            <span>
                                                                {{ $perkembangan->tanggal_update
                                                                    ? \Carbon\Carbon::parse($perkembangan->tanggal_update)->format('d M Y, H:i')
                                                                    : '-' }}
                                                            </span>
                                                        </div>

                                                        <div class="save-wrapper">
                                                            <button type="submit" class="btn-save">
                                                                <i class="fa-solid fa-floppy-disk"></i>
                                                                Simpan Perubahan
                                                            </button>
                                                        </div>

                                                    </div>
                                                </form>
                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </details>

                        @empty

                            <div class="empty-growth">
                                Belum ada data perkembangan tanaman.
                            </div>

                        @endforelse

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-state">
            <div class="empty-icon">🌱</div>
            <h3>Belum Ada Tanaman</h3>
            <p>Pengguna ini belum memiliki tanaman yang terdaftar.</p>
        </div>

    @endif

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const selector = document.getElementById('plantSelector');
        const selectionMessage = document.getElementById('selectionMessage');
        const plantCards = document.querySelectorAll('.plant-card');

        if (!selector) {
            return;
        }

        selector.addEventListener('change', function() {

            const selectedPlantId = this.value;

            plantCards.forEach(card => {
                card.hidden = true;
            });

            if (selectedPlantId === '') {

                selectionMessage.style.display = 'block';

                selectionMessage.innerHTML =
                    '🌱 Silakan pilih tanaman yang ingin kamu lihat terlebih dahulu.';

                return;
            }

            const selectedCard = document.querySelector(
                '.plant-card[data-plant-id="' + selectedPlantId + '"]'
            );

            if (selectedCard) {

                selectedCard.hidden = false;
                selectionMessage.style.display = 'none';

            } else {

                selectionMessage.style.display = 'block';
                selectionMessage.innerHTML = 'Tanaman yang dipilih tidak ditemukan.';

            }

        });

    });

    function toggleMeasurement(id, button) {

        const detail = document.getElementById(id);

        if (!detail) return;

        const isOpen = detail.classList.contains('show');

        detail.classList.toggle('show', !isOpen);
        button.classList.toggle('active', !isOpen);

    }
</script>

</body>
</html>
