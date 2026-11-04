<x-layouts.app title="Pendaftaran Poli">
    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6">

        {{-- Header Halaman --}}
        <div class="mb-8 text-center sm:text-left">
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight flex items-center justify-center sm:justify-start gap-2">
                <i class="fas fa-notes-medical text-blue-600"></i>
                Pendaftaran Poli Pasien
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Silakan pilih poliklinik dan jadwal dokter yang tersedia untuk melakukan pendaftaran pemeriksaan.
            </p>
        </div>

        {{-- Alert Notifikasi Sukses --}}
        @if(session('message') || session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 shadow-sm">
                <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center shrink-0 font-bold">
                    ✓
                </div>
                <div class="text-sm">
                    <p class="font-semibold">Berhasil!</p>
                    <p class="text-emerald-700 text-xs mt-0.5">{{ session('message') ?? session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Alert Notifikasi Error Validasi --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-start gap-3 shadow-sm">
                <div class="w-8 h-8 rounded-lg bg-red-500 text-white flex items-center justify-center shrink-0 font-bold">
                    !
                </div>
                <div class="text-sm">
                    <p class="font-semibold mb-1">Terjadi Kesalahan Form:</p>
                    <ul class="list-disc pl-4 text-xs space-y-1 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Card Main Form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 sm:p-8">

                <form action="{{ route('pasien.daftar.submit') }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Hidden Input id_pasien --}}
                    <input type="hidden" name="id_pasien" value="{{ auth()->user()->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Nama Pasien (Otomatis dari Auth) --}}
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label for="nama_pasien" class="block text-sm font-semibold text-slate-700">
                                    Nama Pasien
                                </label>
                                <span class="text-xs font-medium px-2 py-0.5 bg-slate-100 text-slate-500 rounded border border-slate-200">
                                    Otomatis
                                </span>
                            </div>
                            <input type="text"
                                   id="nama_pasien"
                                   value="{{ auth()->user()->nama ?? auth()->user()->name ?? 'Nama Pasien' }}"
                                   class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 cursor-not-allowed focus:outline-none"
                                   readonly>
                        </div>

                        {{-- Nomor Rekam Medis (Otomatis dari Auth) --}}
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label for="no_rm" class="block text-sm font-semibold text-slate-700">
                                    Nomor Rekam Medis (No. RM)
                                </label>
                                <span class="text-xs font-medium px-2 py-0.5 bg-slate-100 text-slate-500 rounded border border-slate-200">
                                    Otomatis
                                </span>
                            </div>
                            <input type="text"
                                   id="no_rm"
                                   name="no_rm"
                                   value="{{ auth()->user()->no_rm ?? 'RM-BELUM-SET' }}"
                                   class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 cursor-not-allowed focus:outline-none"
                                   readonly>
                        </div>

                    </div>

                    {{-- Pilih Poli --}}
                    <div>
                        <label for="id_poli" class="block text-sm font-semibold text-slate-700 mb-2">
                            Pilih Poli <span class="text-red-500">*</span>
                        </label>
                        <select name="id_poli"
                                id="id_poli"
                                class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition shadow-sm"
                                required>
                            <option value="">-- Pilih Poli --</option>
                            @foreach($polis ?? [] as $poli)
                                <option value="{{ $poli->id }}" {{ old('id_poli') == $poli->id ? 'selected' : '' }}>
                                    {{ $poli->nama_poli }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pilih Jadwal Periksa --}}
                    <div>
                        <label for="id_jadwal" class="block text-sm font-semibold text-slate-700 mb-2">
                            Pilih Jadwal Periksa <span class="text-red-500">*</span>
                        </label>
                        <select name="id_jadwal"
                                id="id_jadwal"
                                class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition shadow-sm"
                                required>
                            <option value="">-- Pilih Jadwal Dokter --</option>
                            @foreach($jadwals ?? [] as $jadwal)
                                <option value="{{ $jadwal->id }}" {{ old('id_jadwal') == $jadwal->id ? 'selected' : '' }}>
                                    👨‍⚕️ {{ $jadwal->dokter->nama ?? $jadwal->dokter->name ?? 'Dokter' }} | {{ $jadwal->hari }}, {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Keluhan --}}
                    <div>
                        <label for="keluhan" class="block text-sm font-semibold text-slate-700 mb-2">
                            Keluhan Kesehatan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="keluhan"
                                  id="keluhan"
                                  rows="4"
                                  placeholder="Tuliskan keluhan atau gejala yang Anda rasakan secara singkat..."
                                  class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-sm text-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition shadow-sm resize-none"
                                  required>{{ old('keluhan') }}</textarea>
                    </div>

                    {{-- Button Submit --}}
                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                        <button type="submit"
                                class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer border-0">
                            <i class="fas fa-paper-plane text-xs"></i>
                            <span>Daftar Poli Sekarang</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</x-layouts.app>