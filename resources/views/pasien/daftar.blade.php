<x-layouts.app>
    <div class="w-full flex justify-center items-start px-4 py-5">
        <div class="w-full max-w-[430px] bg-white rounded-lg shadow-sm border border-slate-100 px-3 py-4 sm:px-3.5">

            {{-- Notifikasi Pesan Sukses --}}
            @if(session('message'))
                <div class="mb-3 px-3 py-2 text-[11px] rounded bg-emerald-100 border border-emerald-300 text-emerald-700">
                    {{ session('message') }}
                </div>
            @endif

            {{-- Notifikasi Error Validasi --}}
            @if ($errors->any())
                <div class="mb-3 px-3 py-2 text-[11px] rounded bg-red-100 border border-red-300 text-red-700">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Judul Halaman --}}
            <div class="text-center mb-4">
                <h2 class="text-base font-bold text-slate-800 flex items-center justify-center gap-1.5">
                    <span>📑</span>
                    Pendaftaran Poli
                </h2>
            </div>

            {{-- Form Pendaftaran --}}
            <form action="{{ route('pasien.daftar.submit') }}"
                  method="POST"
                  class="space-y-2.5">
                @csrf

                {{-- Hidden Input untuk id_pasien (Wajib untuk validasi controller kamu) --}}
                <input type="hidden" name="id_pasien" value="{{ auth()->user()->id }}">

                {{-- Nomor Rekam Medis --}}
                <div>
                    <label for="no_rm"
                           class="block text-[10px] font-semibold text-slate-700 mb-1">
                        Nomor Rekam Medis
                    </label>

                    <input type="text"
                           id="no_rm"
                           name="no_rm"
                           value="{{ auth()->user()->no_rm ?? '202603-005' }}"
                           class="w-full h-[23px] px-2 bg-slate-100 border border-slate-200 rounded-md text-[10px] text-slate-600 focus:outline-none cursor-not-allowed"
                           readonly>
                </div>

                {{-- Pilih Poli (Disesuaikan ke name="id_poli") --}}
                <div>
                    <label for="id_poli"
                           class="block text-[10px] font-semibold text-slate-700 mb-1">
                        Pilih Poli
                    </label>

                    <select name="id_poli"
                            id="id_poli"
                            class="w-full h-[24px] px-2 bg-white border border-slate-200 rounded-md text-[10px] text-slate-700 focus:outline-none focus:border-blue-500"
                            required>
                        <option value="">-- Pilih Poli --</option>

                        @foreach($polis ?? [] as $poli)
                            <option value="{{ $poli->id }}" {{ old('id_poli') == $poli->id ? 'selected' : '' }}>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Jadwal Periksa (Disesuaikan ke name="id_jadwal") --}}
                <div>
                    <label for="id_jadwal"
                           class="block text-[10px] font-semibold text-slate-700 mb-1">
                        Pilih Jadwal Periksa
                    </label>

                    <select name="id_jadwal"
                            id="id_jadwal"
                            class="w-full h-[24px] px-2 bg-white border border-slate-200 rounded-md text-[10px] text-slate-700 focus:outline-none focus:border-blue-500"
                            required>
                        <option value="">-- Pilih Jadwal --</option>

                        @foreach($jadwals ?? [] as $jadwal)
                            <option value="{{ $jadwal->id }}" {{ old('id_jadwal') == $jadwal->id ? 'selected' : '' }}>
                                {{ $jadwal->dokter->nama ?? 'Dokter' }} |
                                {{ $jadwal->hari }},
                                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Keluhan --}}
                <div>
                    <label for="keluhan"
                           class="block text-[10px] font-semibold text-slate-700 mb-1">
                        Keluhan
                    </label>

                    <textarea name="keluhan"
                              id="keluhan"
                              rows="3"
                              placeholder="Tulis keluhan anda..."
                              class="w-full h-[46px] px-2 py-1.5 bg-white border border-slate-200 rounded-md text-[10px] text-slate-700 focus:outline-none focus:border-blue-500 resize-y"
                              required>{{ old('keluhan') }}</textarea>
                </div>

                {{-- Tombol Submit --}}
                <div class="flex justify-end pt-1">
                    <button type="submit"
                            class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-black font-medium text-[10px] rounded-md shadow-sm transition">
                        Daftar Poli
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-layouts.app>