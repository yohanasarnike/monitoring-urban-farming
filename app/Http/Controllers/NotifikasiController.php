<?php

namespace App\Http\Controllers;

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

    private function ambilKriteria($namaBibit)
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

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = $this->resolveUserId();

        Carbon::setLocale('id');
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $hariIni = [];
        $mingguIni = [];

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
            $gagalDekrip = false;

            try {
                $teksJawaban = Crypt::decryptString($balas->jawaban_konsultasi);
            } catch (DecryptException $e) {
                if (str_starts_with(trim($balas->jawaban_konsultasi), 'eyJpdiI6')) {
                    $gagalDekrip = true;
                } else {
                    $teksJawaban = $balas->jawaban_konsultasi;
                }
            }

            if ($gagalDekrip || trim($teksJawaban) === '') {
                $pesanBalasan = 'mengirim balasan baru pada konsultasi tanamanmu';
            } else {
                $ringkasan = mb_strlen($teksJawaban) > 75
                    ? mb_substr($teksJawaban, 0, 75) . '...'
                    : $teksJawaban;
                $pesanBalasan = "membalas konsultasimu: \"{$ringkasan}\"";
            }

            $notifBalasan = [
                'id'      => 'konsultasi_' . $balas->id_konsultasi,
                'tipe'    => 'konsultasi',
                'url'     => route('konsultasi.chat'),
                'label'   => 'Balasan Admin',
                'pesan'   => $pesanBalasan,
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

        $jadwalPerawatan = DB::table('perawatan')
            ->join('tanaman_ditanam', 'perawatan.id_tanaman_ditanam', '=', 'tanaman_ditanam.id_tanaman_ditanam')
            ->where('perawatan.id_pemilik_tanaman', $userId)
            ->select(
                'perawatan.id_jadwal',
                'perawatan.id_tanaman_ditanam',
                'perawatan.tanggal_perawatan',
                'perawatan.waktu_perawatan',
                'perawatan.jenis_pupuk',
                'perawatan.keterangan',
                'perawatan.status',
                'tanaman_ditanam.jenis_bibit',
                'tanaman_ditanam.lokasi_tanam'
            )
            ->orderBy('perawatan.tanggal_perawatan', 'desc')
            ->orderBy('perawatan.waktu_perawatan', 'desc')
            ->get();

        $tanggalSudahTercatat = [];

        foreach ($jadwalPerawatan as $item) {
            $tgl = Carbon::parse($item->tanggal_perawatan)->startOfDay();
            $tanggalFormat = $tgl->format('Y-m-d');
            $tanggalSudahTercatat[$item->id_tanaman_ditanam . '_' . $tanggalFormat] = true;

            $waktuFull = $item->waktu_perawatan
                ? Carbon::parse($tanggalFormat . ' ' . $item->waktu_perawatan)
                : $tgl;

            $aksi = 'perawatan';
            $ketRaw = trim((string) ($item->keterangan ?? ''));
            $ketLower = strtolower($ketRaw);
            $pupuk = trim((string) ($item->jenis_pupuk ?? ''));

            if (str_contains($ketLower, 'siram')) {
                $aksi = 'penyiraman';
            } elseif (($pupuk !== '' && $pupuk !== '-') || str_contains($ketLower, 'pupuk')) {
                $aksi = 'pemupukan' . ($pupuk !== '' && $pupuk !== '-' ? ' (' . $pupuk . ')' : '');
            } elseif ($ketRaw !== '' && $ketRaw !== '-') {
                $aksi = rtrim($ketRaw, '.');
            }

            $notifData = [
                'id'      => 'perawatan_' . $item->id_jadwal,
                'tipe'    => 'perawatan',
                'url'     => url('/jadwal-perawatan?id=' . $item->id_tanaman_ditanam . '&tanggal=' . $tanggalFormat),
                'label'   => 'Jadwal Perawatan',
                'tanaman' => $item->jenis_bibit,
                'lokasi'  => $item->lokasi_tanam,
                'pesan'   => "saatnya melakukan {$aksi} untuk {$item->jenis_bibit}" . ($item->lokasi_tanam ? " ({$item->lokasi_tanam})" : ""),
                'waktu'   => $tgl->isToday()
                                ? $waktuFull->diffForHumans()
                                : strtolower($tgl->translatedFormat('d F')),
            ];

            if ($tgl->isToday()) {
                $hariIni[] = $notifData;
            } elseif ($tgl->between($startOfWeek, $endOfWeek)) {
                $mingguIni[] = $notifData;
            }
        }

        $tanamanUser = DB::table('tanaman_ditanam')
            ->where('id_pemilik_tanaman', $userId)
            ->get();

        foreach ($tanamanUser as $tanaman) {
            if (empty($tanaman->tanggal_tanam)) {
                continue;
            }

            $kriteria = $this->ambilKriteria($tanaman->jenis_bibit);
            $usiaPanen = $kriteria && (int) $kriteria->usia_panen > 0
                ? (int) $kriteria->usia_panen
                : 30;

            $tanggalTanam = Carbon::parse($tanaman->tanggal_tanam)->startOfDay();

            for ($hari = 0; $hari <= $usiaPanen; $hari++) {
                $tglJadwal = $tanggalTanam->copy()->addDays($hari);
                $tanggalFormat = $tglJadwal->format('Y-m-d');

                if (isset($tanggalSudahTercatat[$tanaman->id_tanaman_ditanam . '_' . $tanggalFormat])) {
                    continue;
                }

                if (!$tglJadwal->isToday() && !$tglJadwal->between($startOfWeek, $endOfWeek)) {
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

                $notifAuto = [
                    'id'      => 'auto_' . $tanaman->id_tanaman_ditanam . '_' . $tanggalFormat,
                    'tipe'    => 'perawatan',
                    'url'     => url('/jadwal-perawatan?id=' . $tanaman->id_tanaman_ditanam . '&tanggal=' . $tanggalFormat),
                    'label'   => 'Jadwal Perawatan',
                    'tanaman' => $tanaman->jenis_bibit,
                    'lokasi'  => $tanaman->lokasi_tanam,
                    'pesan'   => "saatnya melakukan {$aksi} untuk {$tanaman->jenis_bibit}" . ($tanaman->lokasi_tanam ? " ({$tanaman->lokasi_tanam})" : ""),
                    'waktu'   => $tglJadwal->isToday()
                                    ? $waktuFull->diffForHumans()
                                    : strtolower($tglJadwal->translatedFormat('d F')),
                ];

                if ($tglJadwal->isToday()) {
                    $hariIni[] = $notifAuto;
                } else {
                    $mingguIni[] = $notifAuto;
                }
            }

            if ($kriteria && !empty($kriteria->usia_panen)) {
                $estimasiPanen = $tanggalTanam->copy()->addDays((int) $kriteria->usia_panen);
                $sisaHari = $today->diffInDays($estimasiPanen, false);

                if ($sisaHari >= 0 && $sisaHari <= 3) {
                    $teksPanen = $sisaHari === 0
                        ? "hari ini memasuki estimasi panen {$tanaman->jenis_bibit}!"
                        : "estimasi panen {$tanaman->jenis_bibit} dalam {$sisaHari} hari lagi";

                    array_unshift($hariIni, [
                        'id'      => 'panen_' . $tanaman->id_tanaman_ditanam,
                        'tipe'    => 'panen',
                        'url'     => url('/jadwal-perawatan?id=' . $tanaman->id_tanaman_ditanam),
                        'label'   => 'Info Panen',
                        'tanaman' => $tanaman->jenis_bibit,
                        'pesan'   => $teksPanen,
                        'waktu'   => 'Hari ini',
                    ]);
                }
            }
        }

        $jumlahNotifBelumDikerjakan = count($hariIni);

        return view('notifications', compact('hariIni', 'mingguIni', 'jumlahNotifBelumDikerjakan'));
    }
}