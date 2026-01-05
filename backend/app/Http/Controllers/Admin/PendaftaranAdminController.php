<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranAdminController extends Controller
{
    // lihat semua pendaftaran
    public function index()
    {
        return Pendaftaran::with(['user', 'pelatihan'])->get();
    }

    // seleksi peserta
    public function seleksi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak'
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->status = $request->status;
        $pendaftaran->save();

        return response()->json([
            'message' => 'Status pendaftaran berhasil diubah'
        ]);
    }
}
