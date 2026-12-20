<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Carbon\Carbon;

class NotifikasiController extends Controller
{
    private function resolveUserId()
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        return $user->id_pemilik_tanaman ?? $user->id_pemilik ?? Auth::id();
    }

    private function adminNotifications()
    {
        Carbon::setLocale('id');

        $hariIni = [];
        $mingguIni = [];

        $konsultasiMasuk = Konsultasi::pendingUntukAdmin();

        foreach ($konsultasiMasuk as $item) {
            $tgl = !empty($item->waktu_konsultasi)
                ? Carbon::parse($item->waktu_konsultasi)
                : Carbon::now();

            $targetText = !empty($item->pertanyaan_konsultasi)
                ? $item->pertanyaan_konsultasi
                : ($item->jawaban_konsultasi ?? '');

            $teksPesan = '';
            if (!empty($targetText)) {
                try {
                    $teksPesan = Crypt::decryptString($targetText);
                } catch (DecryptException $e) {
                    $teksPesan = $targetText;
                }
            }

            $ringkasan = mb_strlen($teksPesan) > 80
                ? mb_substr($teksPesan, 0, 80) . '...'
                : $teksPesan;

            $rawStatus = strtolower(trim($item->status ?? ''));
            $url = $rawStatus === 'berjalan'
                ? route('admin.konsultasi.chat', $item->id_pemilik_tanaman)
                : route('admin.konsultasi', ['tab' => 'belum_ditangani']);

            $namaUser = $item->username ?: 'Pengguna';
            $pesanTampil = $ringkasan !== ''
                ? "mengirim konsultasi baru: \"{$ringkasan}\""
                : 'mengirim konsultasi baru yang perlu ditangani';

            $notifAdmin = [
                'id'      => 'admin_konsultasi_' . $item->id_konsultasi,
                'tipe'    => 'konsultasi',
                'unread'  => true,
                'url'     => $url,
                'label'   => $namaUser,
                'pesan'   => $pesanTampil,
                'waktu'   => $tgl->isToday()
                                ? $tgl->diffForHumans()
                                : strtolower($tgl->translatedFormat('d F Y H:i')),
            ];

            if ($tgl->isToday()) {
                $hariIni[] = $notifAdmin;
            } else {
                $mingguIni[] = $notifAdmin;
            }
        }

        $jumlahNotifBelumDikerjakan = count($hariIni) + count($mingguIni);
        $isAdmin = true;

        return view('notifications', compact(
            'hariIni',
            'mingguIni',
            'jumlahNotifBelumDikerjakan',
            'isAdmin'
        ));
    }

    private static function ambilKriteria($namaBibit)
    {
        $namaBibit = trim((string) $namaBibit);

        $kriteria = DB::table('kriteria_tanaman')
            ->whereRaw('LOWER(TRIM(nama_tanaman)) = ?', [strtolower($namaBibit)])
            ->first();

        if (!$kriteria) {
            $kriteria = DB::table('kriteria_tanaman')
                ->where('nama_tanaman', 'LIKE', '%' . $namaBibit . '%')
                ->first();
        }

        return $kriteria;
    }

    /**
     * Membangun daftar notifikasi pengguna (hariIni & mingguIni).
     */
    public static function buildUserNotifications($userId)
    {
        if (!$userId) {
            return [
                'hariIni' => [],
                'mingguIni' => [],
            ];
        }

        Carbon::setLocale('id');
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $hariIni = [];
        $mingguIni = [];

        // 1. Ambil balasan konsultasi dari admin milik user yang sedang login
        $balasanKonsultasi = DB::table('konsultasi')
            ->where('id_pemilik_tanaman', $userId)
            ->whereNotNull('jawaban_konsultasi')
            ->where('jawaban_konsultasi', '!=', '')
            ->orderBy('id_konsultasi', 'desc')
            ->get();

        foreach ($balasanKonsultasi as $balas) {
            $tgl = !empty($balas->waktu_konsultasi)
                ? Carbon::parse($balas->waktu_konsultasi)
                : Carbon::now();

            $teksJawaban = '';
            try {
                $teksJawaban = Crypt::decryptString($balas->jawaban_konsultasi);
            } catch (DecryptException $e) {
                $teksJawaban = $balas->jawaban_konsultasi;
            }

            $ringkasan = mb_strlen($teksJawaban) > 80
                ? mb_substr($teksJawaban, 0, 80) . '...'
                : $teksJawaban;

            $notifBalasan = [
                'id'      => 'konsultasi_' . $balas->id_konsultasi,
                'tipe'    => 'konsultasi',
                'unread'  => true,
                'url'     => route('konsultasi.chat'),
                'label'   => 'Balasan Admin',
                'pesan'   => "membalas konsultasimu: \"{$ringkasan}\"",
                'waktu'   => $tgl->isToday()
                                ? $tgl->diffForHumans()
                                : strtolower($tgl->translatedFormat('d F Y')),
            ];

            if ($tgl->isToday()) {
                $hariIni[] = $notifBalasan;
            } else {
                $mingguIni[] = $notifBalasan;
            }
        }

        // 2. Ambil catatan aktual jadwal perawatan dari tabel perawatan
        $jadwalPerawatan = DB::table('perawatan')
            ->join('tanaman_ditanam', 'perawatan.id_tanaman_ditanam', '=', 'tanaman_ditanam.id_tanaman_ditanam')
            ->where('perawatan.id_pemilik_tanaman', $userId)
            ->select(
                'perawatan.id_jadwal',
                'perawatan.id_tanaman_ditanam',
                'perawatan.tanggal_perawatan',
                'perawatan.waktu_perawatan',
                'perawatan.jenis_pupuk',
                'perawatan.kondisi',
                'perawatan.keterangan',
                'perawatan.status',
                'tanaman_ditanam.jenis_bibit',
                'tanaman_ditanam.lokasi_tanam'
            )
            ->orderBy('perawatan.tanggal_perawatan', 'asc')
            ->orderBy('perawatan.waktu_perawatan', 'asc')
            ->get();

        $tanggalSudahTercatat = [];
        $mingguIniJadwal = [];
        $akhirMingguDepan = $today->copy()->addDays(7)->endOfDay();

        foreach ($jadwalPerawatan as $item) {
            if (empty($item->tanggal_perawatan)) {
                continue;
            }

            $tgl = Carbon::parse($item->tanggal_perawatan)->startOfDay();
            $tanggalFormat = $tgl->format('Y-m-d');
            $tanggalSudahTercatat[$item->id_tanaman_ditanam . '_' . $tanggalFormat] = true;

            // Jadwal yang sudah selesai dikerjakan tidak perlu dimunculkan sebagai pengingat tugas
            $sudahSelesai = strtolower(trim($item->status ?? '')) === 'selesai';
            if ($sudahSelesai) {
                continue;
            }

            $waktuFull = $item->waktu_perawatan
                ? Carbon::parse($tanggalFormat . ' ' . $item->waktu_perawatan)
                : $tgl;

            $aksi = 'perawatan';
            $ketRaw = trim((string) ($item->keterangan ?? ''));
            $ketLower = strtolower($ketRaw);
            $pupuk = trim((string) ($item->jenis_pupuk ?? ''));

            if (strtolower(trim($item->kondisi ?? '')) === 'siap panen' || str_contains($ketLower, 'panen')) {
                $aksi = 'pengecekan siap panen';
            } elseif (str_contains($ketLower, 'penyiraman dan pemupukan')) {
                $aksi = 'penyiraman dan pemupukan' . ($pupuk !== '' && $pupuk !== '-' ? ' (' . $pupuk . ')' : '');
            } elseif (str_contains($ketLower, 'siram')) {
                $aksi = 'penyiraman';
            } elseif (($pupuk !== '' && $pupuk !== '-') || str_contains($ketLower, 'pupuk')) {
                $aksi = 'pemupukan' . ($pupuk !== '' && $pupuk !== '-' ? ' (' . $pupuk . ')' : '');
            } elseif ($ketRaw !== '' && $ketRaw !== '-') {
                $aksi = rtrim($ketRaw, '.');
            }

            $lokasiTeks = $item->lokasi_tanam ? " ({$item->lokasi_tanam})" : '';
            $urlJadwal = url('/jadwal-perawatan?id=' . $item->id_tanaman_ditanam . '&tanggal=' . $tanggalFormat . '&month=' . $tgl->month . '&year=' . $tgl->year);

            if ($tgl->isToday()) {
                $hariIni[] = [
                    'id'        => 'perawatan_' . $item->id_jadwal,
                    'tipe'      => 'perawatan',
                    'unread'    => true,
                    'url'       => $urlJadwal,
                    'label'     => 'Jadwal Perawatan',
                    'tanaman'   => $item->jenis_bibit,
                    'lokasi'    => $item->lokasi_tanam,
                    'pesan'     => "saatnya melakukan {$aksi} untuk {$item->jenis_bibit}{$lokasiTeks}",
                    'waktu'     => $waktuFull->diffForHumans(),
                ];
            } elseif ($tgl->gt($today) && $tgl->lte($akhirMingguDepan)) {
                $mingguIniJadwal[] = [
                    'sort_date' => $tanggalFormat . ' ' . ($item->waktu_perawatan ?? '08:00:00'),
                    'id'        => 'perawatan_' . $item->id_jadwal,
                    'tipe'      => 'perawatan',
                    'unread'    => false,
                    'url'       => $urlJadwal,
                    'label'     => 'Jadwal Perawatan',
                    'tanaman'   => $item->jenis_bibit,
                    'lokasi'    => $item->lokasi_tanam,
                    'pesan'     => "dijadwalkan {$aksi} untuk {$item->jenis_bibit}{$lokasiTeks}",
                    'waktu'     => strtolower($tgl->translatedFormat('l, d F')),
                ];
            }
        }

        // 3. Bangkitkan jadwal perawatan otomatis sesuai aturan TanamanController + info panen
        $tanamanUser = DB::table('tanaman_ditanam')
            ->where('id_pemilik_tanaman', $userId)
            ->get();

        foreach ($tanamanUser as $tanaman) {
            if (empty($tanaman->tanggal_tanam)) {
                continue;
            }

            $kriteria = self::ambilKriteria($tanaman->jenis_bibit);
            if (!$kriteria || (int) $kriteria->usia_panen <= 0) {
                continue;
            }

            $usiaPanen = (int) $kriteria->usia_panen;
            $tanggalTanam = Carbon::parse($tanaman->tanggal_tanam)->startOfDay();
            $lokasiTeks = $tanaman->lokasi_tanam ? " ({$tanaman->lokasi_tanam})" : '';

            for ($hari = 0; $hari <= $usiaPanen; $hari++) {
                $tglJadwal = $tanggalTanam->copy()->addDays($hari);
                $tanggalFormat = $tglJadwal->format('Y-m-d');

                // Lewati jika sudah ada di tabel perawatan agar tidak dobel
                if (isset($tanggalSudahTercatat[$tanaman->id_tanaman_ditanam . '_' . $tanggalFormat])) {
                    continue;
                }

                // Hanya ambil jadwal untuk hari ini atau 7 hari ke depan
                $isHariIni = $tglJadwal->isToday();
                $isMingguIni = $tglJadwal->gt($today) && $tglJadwal->lte($akhirMingguDepan);
                if (!$isHariIni && !$isMingguIni) {
                    continue;
                }

                $penyiraman = $hari > 0 && $hari % 2 === 0;
                $pemupukan = $hari > 0 && $hari % 7 === 0;
                $panen = $hari === $usiaPanen;

                if ($hari === 0) {
                    $jam = '07:30:00';
                    $aksi = 'pemantauan awal';
                } elseif ($panen) {
                    $jam = '08:00:00';
                    $aksi = 'pengecekan siap panen';
                } elseif ($pemupukan && $penyiraman) {
                    $jam = '09:00:00';
                    $aksi = 'penyiraman dan pemupukan (Pupuk Organik Cair)';
                } elseif ($pemupukan) {
                    $jam = '09:00:00';
                    $aksi = 'pemupukan (Pupuk Organik Cair)';
                } elseif ($penyiraman) {
                    $jam = '08:00:00';
                    $aksi = 'penyiraman';
                } else {
                    continue;
                }

                $waktuFull = Carbon::parse($tanggalFormat . ' ' . $jam);
                $urlJadwal = url('/jadwal-perawatan?id=' . $tanaman->id_tanaman_ditanam . '&tanggal=' . $tanggalFormat . '&month=' . $tglJadwal->month . '&year=' . $tglJadwal->year);

                if ($isHariIni) {
                    $hariIni[] = [
                        'id'        => 'auto_' . $tanaman->id_tanaman_ditanam . '_' . $tanggalFormat,
                        'tipe'      => 'perawatan',
                        'unread'    => true,
                        'url'       => $urlJadwal,
                        'label'     => 'Jadwal Perawatan',
                        'tanaman'   => $tanaman->jenis_bibit,
                        'lokasi'    => $tanaman->lokasi_tanam,
                        'pesan'     => "saatnya melakukan {$aksi} untuk {$tanaman->jenis_bibit}{$lokasiTeks}",
                        'waktu'     => $waktuFull->diffForHumans(),
                    ];
                } else {
                    $mingguIniJadwal[] = [
                        'sort_date' => $tanggalFormat . ' ' . $jam,
                        'id'        => 'auto_' . $tanaman->id_tanaman_ditanam . '_' . $tanggalFormat,
                        'tipe'      => 'perawatan',
                        'unread'    => false,
                        'url'       => $urlJadwal,
                        'label'     => 'Jadwal Perawatan',
                        'tanaman'   => $tanaman->jenis_bibit,
                        'lokasi'    => $tanaman->lokasi_tanam,
                        'pesan'     => "dijadwalkan {$aksi} untuk {$tanaman->jenis_bibit}{$lokasiTeks}",
                        'waktu'     => strtolower($tglJadwal->translatedFormat('l, d F')),
                    ];
                }
            }

            // Cek estimasi panen H-3 sampai hari H
            $estimasiPanen = $tanggalTanam->copy()->addDays($usiaPanen);
            $sisaHari = $today->diffInDays($estimasiPanen, false);

            if ($sisaHari >= 0 && $sisaHari <= 3) {
                $teksPanen = $sisaHari === 0
                    ? "hari ini memasuki estimasi panen {$tanaman->jenis_bibit}!"
                    : "estimasi panen {$tanaman->jenis_bibit} dalam {$sisaHari} hari lagi";

                array_unshift($hariIni, [
                    'id'      => 'panen_' . $tanaman->id_tanaman_ditanam,
                    'tipe'    => 'panen',
                    'unread'  => true,
                    'url'     => url('/jadwal-perawatan?id=' . $tanaman->id_tanaman_ditanam . '&tanggal=' . $estimasiPanen->format('Y-m-d') . '&month=' . $estimasiPanen->month . '&year=' . $estimasiPanen->year),
                    'label'   => 'Info Panen',
                    'tanaman' => $tanaman->jenis_bibit,
                    'pesan'   => $teksPanen,
                    'waktu'   => 'Hari ini',
                ]);
            }
        }

        usort($mingguIniJadwal, fn ($a, $b) => strcmp($a['sort_date'], $b['sort_date']));
        foreach ($mingguIniJadwal as $jadwalItem) {
            unset($jadwalItem['sort_date']);
            $mingguIni[] = $jadwalItem;
        }

        return [
            'hariIni' => $hariIni,
            'mingguIni' => $mingguIni,
        ];
    }

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (strtolower(trim($user->ROLE ?? '')) === 'admin') {
            return $this->adminNotifications();
        }

        $userId = $this->resolveUserId();
        $data = self::buildUserNotifications($userId);
        $hariIni = $data['hariIni'];
        $mingguIni = $data['mingguIni'];

        $jumlahNotifBelumDikerjakan = collect($hariIni)
            ->merge(collect($mingguIni)->where('tipe', 'konsultasi'))
            ->filter(fn ($item) => !empty($item['unread']))
            ->count();

        $isAdmin = false;

        return view('notifications', compact('hariIni', 'mingguIni', 'jumlahNotifBelumDikerjakan', 'isAdmin'));
    }
}