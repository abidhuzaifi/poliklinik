<x-layouts.app title="Detail Riwayat Poli">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Detail Riwayat
        </h2>
    </div>

    <div class="w-full flex flex-col gap-5">

        {{-- Informasi Pasien --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Informasi Pemeriksaan</h3>
                </div>
                <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                    <div class="flex flex-col sm:flex-row sm:gap-2">
                        <span class="w-36 text-slate-500 font-medium shrink-0">Nama Pasien</span>
                        <span class="text-slate-800 font-semibold">
                            {{ auth()->user()->nama ?? auth()->user()->name ?? '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-2">
                        <span class="w-36 text-slate-500 font-medium shrink-0">No. Antrian</span>
                        <span class="text-slate-800">{{ $daftar->no_antrian }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-2">
                        <span class="w-36 text-slate-500 font-medium shrink-0">Keluhan</span>
                        <span class="text-slate-800">{{ $daftar->keluhan ?? '-' }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-2">
                        <span class="w-36 text-slate-500 font-medium shrink-0">Poli</span>
                        <span class="text-slate-800">
                            {{ optional($daftar->jadwalPeriksa->dokter->poli)->nama_poli ?? '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-2">
                        <span class="w-36 text-slate-500 font-medium shrink-0">Dokter</span>
                        <span class="text-slate-800">
                            {{ $daftar->jadwalPeriksa->dokter->nama ?? $daftar->jadwalPeriksa->dokter->name ?? '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-2">
                        <span class="w-36 text-slate-500 font-medium shrink-0">Tanggal Periksa</span>
                        <span class="text-slate-800">
                            {{ \Carbon\Carbon::parse($daftar->periksa->tgl_periksa)->format('d/m/Y H:i') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
                </div>
                <div class="px-6 py-5 text-sm text-slate-600">
                    {{ $daftar->periksa->catatan ?: 'Tidak ada catatan' }}
                </div>
            </div>
        </div>

        {{-- Obat yang Diresepkan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                {{-- Header Card dengan Hitungan Jumlah Obat --}}
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                    <h3 class="font-bold text-slate-800">Obat yang Diresepkan</h3>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold whitespace-nowrap">
                        {{ $daftar->periksa->detailPeriksa ? $daftar->periksa->detailPeriksa->count() : 0 }} obat diresepkan
                    </span>
                </div>
                <div class="p-0 overflow-x-auto">
                    @if($daftar->periksa->detailPeriksa && $daftar->periksa->detailPeriksa->count() > 0)
                        <table class="table table-zebra w-full">
                            <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">#</th>
                                    <th class="px-6 py-4">Nama Obat</th>
                                    <th class="px-6 py-4">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($daftar->periksa->detailPeriksa as $index => $detail)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $detail->obat->nama_obat ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                            Rp {{ number_format($detail->obat->harga ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-6 py-5 text-sm text-slate-400">
                            Tidak ada obat yang diresepkan
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Total Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body px-6 py-5 flex flex-row items-center justify-between gap-4">
                <span class="font-bold text-slate-700">Total Biaya Periksa</span>
                <span class="text-2xl font-bold text-[#2d4499] whitespace-nowrap">
                    Rp {{ number_format($daftar->periksa->biaya_periksa ?? 0, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</x-layouts.app>