<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    public function index()
    {
        $riwayats = DaftarPoli::with([
                'jadwalPeriksa.dokter.poli',
                'periksa',
            ])
            ->where('id_pasien', Auth::id())
            ->latest()
            ->get();

        return view('pasien.riwayat.index', compact('riwayats'));
    }

    public function show($id)
    {
        $daftar = DaftarPoli::with([
                'jadwalPeriksa.dokter.poli',
                'periksa.detailPeriksa.obat',
            ])
            ->findOrFail($id);

        // Validasi kepemilikan data & pastikan sudah diperiksa
        abort_if($daftar->id_pasien !== Auth::id(), 403, 'Anda tidak memiliki akses ke data ini.');
        abort_if(!$daftar->periksa, 404, 'Data pemeriksaan belum tersedia.');

        return view('pasien.riwayat.show', compact('daftar'));
    }
}