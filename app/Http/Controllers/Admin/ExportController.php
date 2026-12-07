<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DokterExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Exports\PoliExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    // ================= DOKTER =================
    public function dokterExcel()
    {
        return Excel::download(new DokterExport, 'data-dokter-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function dokterPdf()
    {
        $dokters = User::with('poli')
            ->where('role', 'dokter')
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView('admin.exports.dokter_pdf', compact('dokters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-dokter-' . now()->format('Y-m-d') . '.pdf');
    }

    // ================= PASIEN =================
    public function pasienExcel()
    {
        return Excel::download(new PasienExport, 'data-pasien-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function pasienPdf()
    {
        $pasiens = User::where('role', 'pasien')
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView('admin.exports.pasien_pdf', compact('pasiens'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-pasien-' . now()->format('Y-m-d') . '.pdf');
    }

    // ================= OBAT =================
    public function obatExcel()
    {
        return Excel::download(new ObatExport, 'data-obat-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function obatPdf()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        $pdf = Pdf::loadView('admin.exports.obat_pdf', compact('obats'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('data-obat-' . now()->format('Y-m-d') . '.pdf');
    }

    // ================= POLI =================
    public function poliExcel()
    {
        return Excel::download(new PoliExport, 'data-poli-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function poliPdf()
    {
        $polis = Poli::orderBy('nama_poli')->get();

        $pdf = Pdf::loadView('admin.exports.poli_pdf', compact('polis'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('data-poli-' . now()->format('Y-m-d') . '.pdf');
    }
}