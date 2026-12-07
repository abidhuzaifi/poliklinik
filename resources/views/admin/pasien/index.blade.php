<x-layouts.app title="Data Pasien">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-800">
            Data Pasien
        </h2>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.pasien.export.excel') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary/90 text-white text-xs sm:text-sm font-semibold rounded-xl transition whitespace-nowrap">
                <i class="fas fa-file-excel text-xs"></i>
                Export Excel
            </a>

            <a href="{{ route('admin.pasien.export.pdf') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary/90 text-white text-xs sm:text-sm font-semibold rounded-xl transition whitespace-nowrap">
                <i class="fas fa-file-pdf text-xs"></i>
                Export PDF
            </a>

            <a href="{{ route('pasien.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary/90 text-white text-xs sm:text-sm font-semibold rounded-xl transition whitespace-nowrap">
                <i class="fas fa-plus text-xs"></i>
                Tambah Pasien
            </a>
        </div>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 overflow-hidden w-full max-w-full min-w-0">
        <div class="card-body p-0 min-w-0">

            <div class="overflow-x-auto w-full max-w-full">
                <table class="table w-full min-w-[780px]">

                    {{-- Table Head --}}
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-3.5 whitespace-nowrap">Nama Pasien</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Email</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">No. KTP</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">No. HP</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Alamat</th>
                            <th class="px-4 py-3.5 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Table Body --}}
                    <tbody class="text-xs sm:text-sm text-slate-700">
                        @forelse($pasiens as $pasien)
                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                            <td class="px-4 py-3.5 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $pasien->nama }}
                            </td>

                            <td class="px-4 py-3.5 text-slate-600 break-all sm:break-normal">
                                {{ $pasien->email }}
                            </td>

                            <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">
                                {{ $pasien->no_ktp ?? '-' }}
                            </td>

                            <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">
                                {{ $pasien->no_hp ?? '-' }}
                            </td>

                            <td class="px-4 py-3.5 text-slate-600 max-w-[200px] truncate" title="{{ $pasien->alamat ?? '-' }}">
                                {{ $pasien->alamat ?? '-' }}
                            </td>

                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">

                                    {{-- Edit --}}
                                    <a href="{{ route('pasien.edit', $pasien->id) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5
                                            bg-amber-500 hover:bg-amber-600
                                            text-slate-900 text-xs font-semibold
                                            rounded-lg transition whitespace-nowrap">
                                        <i class="fas fa-pen text-xs"></i>
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus pasien ini?')"
                                            class="inline-flex items-center gap-1 px-3 py-1.5
                                                bg-red-500 hover:bg-red-600
                                                text-white text-xs font-semibold
                                                rounded-lg transition whitespace-nowrap">
                                            <i class="fas fa-trash text-xs"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Belum ada data pasien
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>