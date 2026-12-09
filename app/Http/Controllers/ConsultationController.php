<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Carbon\Carbon;

class ConsultationController extends Controller
{
    private function resolveUserId()
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        return $user->id_pemilik_tanaman ?? $user->id_pemilik ?? Auth::id();
    }

    private function getDecryptedMessages($userId)
    {
        $messages = Konsultasi::where('id_pemilik_tanaman', $userId)
            ->orderBy('id_konsultasi', 'asc')
            ->get();

        foreach ($messages as $msg) {
            if (!empty($msg->pertanyaan_konsultasi)) {
                try {
                    $msg->pertanyaan_konsultasi = Crypt::decryptString($msg->pertanyaan_konsultasi);
                } catch (DecryptException $e) {
                }
            }

            if (!empty($msg->jawaban_konsultasi)) {
                try {
                    $msg->jawaban_konsultasi = Crypt::decryptString($msg->jawaban_konsultasi);
                } catch (DecryptException $e) {
                }
            }
        }

        return $messages;
    }

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = $this->resolveUserId();
        $messages = $this->getDecryptedMessages($userId);

        return view('konsultasi.chat', compact('messages'));
    }

    public function fetchMessages()
    {
        if (!Auth::check()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Sesi login berakhir.',
            ], 401);
        }

        $userId = $this->resolveUserId();
        $messages = $this->getDecryptedMessages($userId);

        return response()->json([
            'status'   => 'success',
            'messages' => $messages,
        ]);
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Sesi login berakhir, silakan login ulang.'
            ], 401);
        }

        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $userId = $this->resolveUserId();
        $plainText = $request->message;

        $konsultasi = Konsultasi::create([
            'id_pemilik_tanaman'    => $userId,
            'pertanyaan_konsultasi' => Crypt::encryptString($plainText),
            'waktu_konsultasi'      => Carbon::now(),
            'status'                => 'belum_ditangani',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pesan berhasil dikirim dan dienkripsi',
            'data'    => [
                'id'      => $konsultasi->id_konsultasi,
                'message' => $plainText,
            ]
        ]);
    }
}