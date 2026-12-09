<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Konsultasi extends Model
{
    use HasFactory;

    protected $table = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';
    public $timestamps = false;

    protected $fillable = [
        'id_pemilik_tanaman',
        'pertanyaan_konsultasi',
        'jawaban_konsultasi',
        'waktu_konsultasi',
        'status',
    ];

    /**
     * Mengambil daftar konsultasi masuk terbaru per pengguna yang masih perlu ditangani admin.
     */
    public static function pendingUntukAdmin()
    {
        $allChats = DB::table('konsultasi as k')
            ->join('pemilik_tanaman as p', 'p.id_pemilik_tanaman', '=', 'k.id_pemilik_tanaman')
            ->select('k.*', 'p.username', 'p.email')
            ->orderBy('k.id_konsultasi', 'desc')
            ->get();

        return $allChats
            ->groupBy('id_pemilik_tanaman')
            ->map(function ($items) {
                return $items->first();
            })
            ->filter(function ($latest) {
                $rawStatus = strtolower(trim($latest->status ?? ''));

                if (in_array($rawStatus, ['selesai', 'ditolak', 'ditutup'])) {
                    return false;
                }

                $pesanTerakhirDariUser =
                    !empty($latest->pertanyaan_konsultasi) &&
                    empty($latest->jawaban_konsultasi);

                $belumDitangani =
                    ($rawStatus === '' || $rawStatus === 'belum_ditangani');

                return $pesanTerakhirDariUser || $belumDitangani;
            })
            ->values();
    }
}