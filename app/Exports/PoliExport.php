<?php

namespace App\Exports;

use App\Models\Poli;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PoliExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $no = 0;

    public function collection(): Collection
    {
        return Poli::orderBy('nama_poli')->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Poli', 'Keterangan'];
    }

    public function map($poli): array
    {
        return [
            ++$this->no,
            $poli->nama_poli ?? '-',
            $poli->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}