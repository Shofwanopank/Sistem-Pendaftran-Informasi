<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    // Peserta daftar pelatihan
    public function store(Request $request)
    {
        $request->validate([
            'pelatihan_id' => 'required|exists:pelatihans,id',
        ]);

        $user = Auth::user();

        // Cek sudah pernah daftar
        $sudahDaftar = Pendaftaran::where('user_id', $user->id)
            ->where('pelatihan_id', $request->pelatihan_id)
            ->exists();

        if ($sudahDaftar) {
            return response()->json([
                'message' => 'Kamu sudah mendaftar pelatihan ini'
            ], 400);
        }

        Pendaftaran::create([
            'user_id' => $user->id,
            'pelatihan_id' => $request->pelatihan_id,
            'tanggal_daftar' => now(),
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Pendaftaran berhasil'
        ]);
    }

    // Peserta lihat pendaftarannya sendiri
    public function myPendaftaran()
    {
        return Pendaftaran::with('pelatihan')
            ->where('user_id', Auth::id())
            ->get();
    }
}
