<x-layouts.app title="Data Dokter">

    <div class="flex flex-col items-start gap-4 mb-6 min-w-0">
        <h2 class="text-2xl font-bold text-slate-800">
            Data Dokter
        </h2>

        <div class="flex flex-wrap items-center gap-2 min-w-0">
            <a href="{{ route('admin.dokter.export.excel') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition shrink-0">
                <i class="fas fa-file-excel text-xs"></i>
                Export Excel
            </a>

            <a href="{{ route('admin.dokter.export.pdf') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition shrink-0">
                <i class="fas fa-file-pdf text-xs"></i>
                Export PDF
            </a>

            <a href="{{ route('dokter.create') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition shrink-0">
                <i class="fas fa-plus text-xs"></i>
                Tambah Dokter
            </a>
        </div>
    </div>

    @if(session('message'))
        <div class="mb-6 px-5 py-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-3 min-w-0">
            <i class="fas fa-check-circle text-green-500 shrink-0"></i>
            <p class="text-sm font-medium break-words">{{ session('message') }}</p>
        </div>
    @endif

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 overflow-hidden w-full max-w-full min-w-0">
        <div class="card-body p-0 min-w-0">
            <div class="overflow-x-auto w-full max-w-full">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-700">
                        <tr>
                            <th class="px-6 py-4 font-semibold whitespace-nowrap">No</th>
                            <th class="px-6 py-4 font-semibold whitespace-nowrap">Nama Dokter</th>
                            <th class="px-6 py-4 font-semibold whitespace-nowrap">No. KTP</th>
                            <th class="px-6 py-4 font-semibold whitespace-nowrap">No. HP</th>
                            <th class="px-6 py-4 font-semibold whitespace-nowrap">Poli</th>
                            <th class="px-6 py-4 font-semibold whitespace-nowrap">Email</th>
                            <th class="px-6 py-4 font-semibold whitespace-nowrap text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($dokters as $index => $dokter)
                            <tr class="hover:bg-slate-50/50 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>

                                <td class="px-6 py-4 font-medium text-slate-800 whitespace-nowrap">
                                    {{ $dokter->nama }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $dokter->no_ktp }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $dokter->no_hp }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $dokter->poli->nama_poli ?? '-' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $dokter->email }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex justify-center gap-2 shrink-0">
                                        <a href="{{ route('dokter.edit', $dokter->id) }}"
                                            class="flex items-center justify-center w-8 h-8 rounded-lg bg-amber-100 text-amber-600 hover:bg-amber-200 transition shrink-0"
                                            title="Edit">
                                            <i class="fas fa-edit text-sm"></i>
                                        </a>

                                        <form action="{{ route('dokter.destroy', $dokter->id) }}"
                                                method="POST"
                                                class="shrink-0"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokter ini?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 transition shrink-0"
                                                    title="Hapus">
                                                <i class="fas fa-trash-alt text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-user-md text-4xl text-slate-300 mb-3"></i>
                                        <p>Belum ada data dokter yang ditambahkan.</p>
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