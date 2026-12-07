<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Dokter</title>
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
        <h2>LAPORAN DATA DOKTER POLIKLINIK</h2>
        <p>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 22%;">Nama Dokter</th>
                <th style="width: 20%;">Email</th>
                <th style="width: 15%;">Poli</th>
                <th style="width: 14%;">No. HP</th>
                <th style="width: 24%;">Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dokters as $index => $dokter)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $dokter->nama ?? $dokter->name ?? '-' }}</td>
                    <td>{{ $dokter->email ?? '-' }}</td>
                    <td>{{ $dokter->poli->nama_poli ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data dokter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Total Dokter: {{ $dokters->count() }}</div>
</body>
</html>