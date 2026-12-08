<?php

namespace App\Http\Controllers;

use App\Models\TanamanDitanam;
use App\Models\Perawatan;
use App\Models\KriteriaTanaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TanamanController extends Controller
{
    private function resolveUserId()
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        return DB::table('pemilik_tanaman')
            ->where('username', $user->username)
            ->value('id_pemilik_tanaman');
    }

    public function index()
    {
        $idPemilik = $this->resolveUserId();

        if (!$idPemilik) {
            return redirect()->back()->with('error', 'Data pengguna tidak ditemukan.');
        }

        $tanaman = TanamanDitanam::where(
            'id_pemilik_tanaman',
            $idPemilik
        )->get();

        return view('tanaman.index', compact('tanaman'));
    }

    public function updatePerawatan(Request $request, $id)
    {
        $request->validate([
            'suhu' => 'nullable|numeric',
            'pH_tanaman' => 'nullable|numeric',
            'tinggi_tanaman' => 'nullable|numeric',
            'kelembapan' => 'nullable|numeric',
            'jenis_pupuk' => 'nullable|string',
            'kondisi' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $idPemilik = $this->resolveUserId();

        if (!$idPemilik) {
            return redirect()->back()->with('error', 'Data pengguna tidak ditemukan.');
        }

        $perawatan = Perawatan::where('id_jadwal', $id)
            ->where('id_pemilik_tanaman', $idPemilik)
            ->first();

        if (!$perawatan) {
            return redirect()->back()->with('error', 'Data perawatan tidak ditemukan.');
        }

        $perawatan->suhu = $request->suhu;
        $perawatan->pH_tanaman = $request->pH_tanaman;
        $perawatan->tinggi_tanaman = $request->tinggi_tanaman;
        $perawatan->kelembapan = $request->kelembapan;
        $perawatan->jenis_pupuk = $request->jenis_pupuk;
        $perawatan->kondisi = $request->kondisi;
        $perawatan->keterangan = $request->keterangan;

        // Mencatat tanggal dan waktu terakhir data diperbarui
        $perawatan->tanggal_update = now();

        $perawatan->save();

        return redirect()->back()->with('success', 'Data monitoring berhasil diperbarui.');
    }
}
