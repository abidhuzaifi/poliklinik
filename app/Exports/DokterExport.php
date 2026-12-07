<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DokterExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $no = 0;

    public function collection(): Collection
    {
        return User::with('poli')
            ->where('role', 'dokter')
            ->orderBy('nama')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Dokter', 'Email', 'Poli', 'No. HP', 'Alamat'];
    }

    public function map($dokter): array
    {
        return [
            ++$this->no,
            $dokter->nama ?? $dokter->name ?? '-',
            $dokter->email ?? '-',
            $dokter->poli->nama_poli ?? '-',
            $dokter->no_hp ?? '-',
            $dokter->alamat ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}