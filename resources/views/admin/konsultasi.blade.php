<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Konsultasi Masuk - Urban Farming</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('/img/bg.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #304238;
        }
        .page-header {
            background: linear-gradient(110deg, #2d7559, #49b88e);
            box-shadow: 0 8px 20px rgba(38, 111, 81, 0.14);
        }
    </style>
</head>
<body class="min-h-screen py-5 px-4 md:px-8">

    <div class="max-w-6xl mx-auto">

        <!-- HEADER GRADASI HIJAU (Tanpa Ikon Lonceng) -->
        <div class="page-header rounded-2xl px-6 py-5 md:px-8 md:py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}"
                   title="Kembali ke Dashboard"
                   class="w-12 h-12 shrink-0 rounded-xl border border-white/30 bg-white/15 hover:bg-white/30 flex items-center justify-center text-xl transition">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl md:text-3xl font-semibold leading-tight">Daftar Konsultasi Masuk</h1>
                    <p class="text-xs md:text-sm text-white/90 mt-1">
                        Kelola {{ $totalHariIni }} konsultasi baru hari ini dari pengguna UrbanFarming.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 self-end sm:self-center">
                <div class="px-4 py-2 rounded-full bg-white/15 border border-white/30 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-seedling text-lime-200"></i>
                    <span>Admin Urban</span>
                </div>
            </div>
        </div>

        <!-- ALERT SUKSES -->
        @if(session('success'))
            <div class="mb-5 bg-white/95 border border-emerald-300 text-emerald-800 px-5 py-3.5 rounded-2xl text-sm font-semibold shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- KARTU FILTER TAB & PENCARIAN -->
        <div class="bg-white/95 backdrop-blur-sm border border-[#e8ece9] rounded-2xl p-4 md:p-5 mb-6 shadow-sm">
            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                <!-- 3 Tab Filter Status -->
                <div class="flex-1 bg-[#e7f4eb] border border-[#cde6d5] rounded-xl p-1.5 grid grid-cols-3 text-center font-bold text-xs md:text-sm">
                    <a href="{{ route('admin.konsultasi', ['tab' => 'belum_ditangani', 'search' => $search]) }}"
                       class="py-2.5 rounded-lg transition {{ $tab === 'belum_ditangani' ? 'bg-[#286c53] text-white shadow-sm' : 'text-[#285d32] hover:bg-white/60' }}">
                        Belum ditangani ({{ $countBelum }})
                    </a>
                    <a href="{{ route('admin.konsultasi', ['tab' => 'berjalan', 'search' => $search]) }}"
                       class="py-2.5 rounded-lg transition {{ $tab === 'berjalan' ? 'bg-[#286c53] text-white shadow-sm' : 'text-[#285d32] hover:bg-white/60' }}">
                        Berjalan ({{ $countBerjalan }})
                    </a>
                    <a href="{{ route('admin.konsultasi', ['tab' => 'selesai', 'search' => $search]) }}"
                       class="py-2.5 rounded-lg transition {{ $tab === 'selesai' ? 'bg-[#286c53] text-white shadow-sm' : 'text-[#285d32] hover:bg-white/60' }}">
                        Selesai ({{ $countSelesai }})
                    </a>
                </div>

                <!-- Input Pencarian Nama User -->
                <form action="{{ route('admin.konsultasi') }}" method="GET" class="w-full md:w-64">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama user..."
                               class="w-full h-11 bg-white border border-[#dce4de] text-gray-700 placeholder:text-gray-400 text-xs font-medium pl-9 pr-3 rounded-xl focus:outline-none focus:border-[#347d61] focus:ring-2 focus:ring-[#347d61]/15">
                    </div>
                </form>
            </div>
        </div>

        <!-- KONTAINER UTAMA DAFTAR KONSULTASI -->
        <div class="bg-white/95 backdrop-blur-sm border border-[#e8ece9] rounded-2xl p-5 md:p-7 shadow-sm">
            <div class="mb-5">
                <h2 class="text-lg font-extrabold text-[#304238]">
                    @if($tab === 'belum_ditangani')
                        Antrean Konsultasi Baru
                    @elseif($tab === 'berjalan')
                        Konsultasi Sedang Berjalan
                    @else
                        Riwayat Konsultasi Selesai
                    @endif
                </h2>
                <p class="text-xs text-[#879189] mt-0.5">
                    Pilih pengguna untuk menanggapi atau membalas pertanyaan seputar tanamannya.
                </p>
            </div>

            <div class="space-y-4">
                @forelse($listKonsultasi as $item)
                    <div class="relative bg-[#f4faf5] hover:bg-[#edf7ef] border border-[#d6eadb] rounded-2xl p-5 transition shadow-xs">

                        <!-- Badge Merah Jumlah Pesan Baru -->
                        @if($tab === 'belum_ditangani')
                            <span class="absolute -top-2.5 -right-2.5 w-7 h-7 bg-red-600 text-white text-xs font-bold rounded-full flex items-center justify-center shadow">
                                {{ $item->unread_count }}
                            </span>
                        @endif

                        <div class="flex items-start gap-4">
                            <!-- Avatar User -->
                            <div class="w-12 h-12 rounded-full bg-[#e2f4e9] text-[#286c53] border border-[#c3e4cf] flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user text-xl"></i>
                            </div>

                            <div class="flex-1 min-w-0">
                                @if($tab === 'selesai')
                                    <h3 class="text-base text-[#304238]">
                                        <span class="font-extrabold">{{ $item->username }}</span> - {{ $item->topik }}
                                    </h3>
                                    <p class="text-xs text-[#64864b] font-semibold mt-0.5">
                                        Status: {{ $item->raw_status === 'ditolak' ? 'Ditolak oleh Admin' : 'Ditutup oleh Admin' }}
                                    </p>
                                @else
                                    <h3 class="text-sm md:text-base font-extrabold text-[#35483c]">
                                        {{ $item->username }}
                                        <span class="text-xs font-normal text-[#8a948d] ml-1">({{ $item->email }})</span>
                                    </h3>
                                    <p class="text-xs md:text-sm text-[#4c5c51] mt-1 line-clamp-2">
                                        {{ $item->preview }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol Aksi Sesuai Tab -->
                        @if($tab === 'belum_ditangani')
                            <div class="grid grid-cols-2 gap-3 mt-4 pt-3 border-t border-[#dfeee3]">
                                <form action="{{ route('admin.konsultasi.status', $item->id_pemilik_tanaman) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="w-full py-2.5 bg-[#f48b84] hover:bg-red-500 text-white font-bold text-xs md:text-sm rounded-xl transition cursor-pointer">
                                        Tolak
                                    </button>
                                </form>

                                <form action="{{ route('admin.konsultasi.status', $item->id_pemilik_tanaman) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="berjalan">
                                    <button type="submit" class="w-full py-2.5 bg-[#286c53] hover:bg-[#1e573f] text-white font-bold text-xs md:text-sm rounded-xl transition cursor-pointer">
                                        Tangani
                                    </button>
                                </form>
                            </div>
                        @elseif($tab === 'berjalan')
                            <div class="grid grid-cols-2 gap-3 mt-4 pt-3 border-t border-[#dfeee3]">
                                <form action="{{ route('admin.konsultasi.status', $item->id_pemilik_tanaman) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="w-full py-2.5 bg-[#f48b84] hover:bg-red-500 text-white font-bold text-xs md:text-sm rounded-xl transition cursor-pointer">
                                        Selesai
                                    </button>
                                </form>

                                <a href="{{ route('admin.konsultasi.chat', $item->id_pemilik_tanaman) }}"
                                   class="w-full py-2.5 bg-[#286c53] hover:bg-[#1e573f] text-white font-bold text-xs md:text-sm rounded-xl transition text-center block">
                                    Buka Chat →
                                </a>
                            </div>
                        @else
                            <div class="flex justify-end mt-3 pt-3 border-t border-[#dfeee3]">
                                <a href="{{ route('admin.konsultasi.chat', $item->id_pemilik_tanaman) }}"
                                   class="px-5 py-2 bg-[#e7f4eb] hover:bg-[#286c53] text-[#286c53] hover:text-white font-bold text-xs rounded-xl transition">
                                    Lihat Detail →
                                </a>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-12 text-[#8a948d]">
                        <i class="fa-regular fa-comments text-4xl text-[#c5d8cb] mb-3"></i>
                        <p class="font-semibold text-sm">Belum ada konsultasi pada kategori ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <script>
        setInterval(function () {
            const searchInput = document.querySelector('input[name="search"]');
            if (!searchInput || document.activeElement !== searchInput) {
                window.location.reload();
            }
        }, 10000);
    </script>

</body>
</html>