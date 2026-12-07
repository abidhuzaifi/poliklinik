<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pasien</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #2d4499; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #2d4499; font-size: 16px; }
        .header p { margin: 4px 0 0; font-size: 10px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #2d4499; color: #ffffff; text-align: left; padding: 8px; font-size: 10px; text-transform: uppercase; }
        td { border: 1px solid #cbd5e1; padding: 7px 8px; vertical-align: top; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .footer { margin-top: 16px; text-align: right; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA PASIEN POLIKLINIK</h2>
        <p>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 13%;">No. RM</th>
                <th style="width: 18%;">Nama Pasien</th>
                <th style="width: 18%;">Email</th>
                <th style="width: 14%;">No. KTP</th>
                <th style="width: 12%;">No. HP</th>
                <th style="width: 21%;">Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pasiens as $index => $pasien)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $pasien->no_rm ?? '-' }}</td>
                    <td>{{ $pasien->nama ?? $pasien->name ?? '-' }}</td>
                    <td>{{ $pasien->email ?? '-' }}</td>
                    <td>{{ $pasien->no_ktp ?? '-' }}</td>
                    <td>{{ $pasien->no_hp ?? '-' }}</td>
                    <td>{{ $pasien->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data pasien.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Total Pasien: {{ $pasiens->count() }}</div>
</body>
</html>