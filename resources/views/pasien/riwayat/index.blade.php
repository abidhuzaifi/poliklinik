<x-layouts.app title="Riwayat Pendaftaran Poli">
    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6">

        {{-- Header Halaman --}}
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-center sm:text-left">
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight flex items-center justify-center sm:justify-start gap-2">
                    <i class="fas fa-history text-blue-600"></i>
                    Riwayat Pendaftaran Poli
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Daftar seluruh riwayat pendaftaran pemeriksaan poli Anda, diurutkan dari yang terbaru.
                </p>
            </div>

            <a href="{{ route('pasien.daftar') }}"
                class="w-full sm:w-auto px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-black font-semibold text-sm rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center gap-2">
                <i class="fas fa-plus text-xs"></i>
                <span>Daftar Poli Baru</span>
            </a>
        </div>

        {{-- Card Tabel Riwayat --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs font-semibold uppercase tracking-wider bg-slate-50 text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 whitespace-nowrap">No</th>
                            <th class="px-6 py-4 whitespace-nowrap">Nama Poli</th>
                            <th class="px-6 py-4 whitespace-nowrap">Nama Dokter</th>
                            <th class="px-6 py-4 whitespace-nowrap">Tanggal / Jadwal</th>
                            <th class="px-6 py-4 whitespace-nowrap text-center">No. Antrian</th>
                            <th class="px-6 py-4 whitespace-nowrap text-center">Status</th>
                            <th class="px-6 py-4 whitespace-nowrap text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($riwayats as $index =>$item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-700">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $item->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->jadwalPeriksa->dokter->nama ?? $item->jadwalPeriksa->dokter->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-800">
                                        {{ $item->created_at->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        <i class="far fa-clock mr-1 text-slate-400"></i>
                                        {{ $item->jadwalPeriksa->hari ?? '' }},
                                        {{ $item->jadwalPeriksa->jam_mulai ?? '' }} - {{ $item->jadwalPeriksa->jam_selesai ?? '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        #{{ $item->no_antrian }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if ($item->periksa)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Belum Diperiksa
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if ($item->periksa)
                                        <a href="{{ route('pasien.riwayat.show', $item->id) }}"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-black text-xs font-semibold rounded-xl shadow-sm hover:shadow transition-all">
                                            <i class="fas fa-eye text-[11px]"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <i class="fas fa-folder-open text-3xl mb-2 text-slate-300"></i>
                                        <p class="text-sm font-medium text-slate-500">Belum ada riwayat pendaftaran poli.</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Silakan lakukan pendaftaran poli terlebih dahulu.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.app>