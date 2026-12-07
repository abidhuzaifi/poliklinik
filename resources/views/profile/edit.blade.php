<x-layouts.app title="Profil & Password">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Pengaturan Profil & Password
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Kelola informasi akun dan keamanan password Anda ({{ strtoupper($user->role) }})
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Card 1: Edit Informasi Profil --}}
        <div class="bg-white shadow-md rounded-2xl border border-slate-200 p-6 h-fit">
            <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">Informasi Profil</h3>
                    <p class="text-xs text-slate-500">Perbarui data diri dan kontak akun Anda</p>
                </div>
            </div>

            @if(session('success_profile'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-2.5 text-sm">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span>{{ session('success_profile') }}</span>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                {{-- Info Khusus Role Pasien (No. RM) --}}
                @if($user->role === 'pasien' && $user->no_rm)
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            No. Rekam Medis (No. RM)
                        </label>
                        <input type="text" value="{{ $user->no_rm }}" disabled
                            class="w-full px-4 py-2.5 text-sm bg-slate-100 text-slate-500 border border-slate-200 rounded-xl cursor-not-allowed">
                    </div>
                @endif

                {{-- Info Khusus Role Dokter (Poli) --}}
                @if($user->role === 'dokter')
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Poli Bertugas
                        </label>
                        <input type="text" value="{{ $user->poli->nama_poli ?? '-' }}" disabled
                            class="w-full px-4 py-2.5 text-sm bg-slate-100 text-slate-500 border border-slate-200 rounded-xl cursor-not-allowed">
                    </div>
                @endif

                {{-- Nama --}}
                <div>
                    <label for="nama" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required
                        class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">
                    @error('nama')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Email
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Hanya tampil untuk Dokter & Pasien --}}
                @if($user->role !== 'admin')
                    {{-- No. KTP --}}
                    <div>
                        <label for="no_ktp" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            No. KTP
                        </label>
                        <input type="text" id="no_ktp" name="no_ktp" value="{{ old('no_ktp', $user->no_ktp) }}"
                            class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">
                        @error('no_ktp')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- No. HP --}}
                    <div>
                        <label for="no_hp" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            No. HP
                        </label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                            class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">
                        @error('no_hp')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label for="alamat" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat
                        </label>
                        <textarea id="alamat" name="alamat" rows="3"
                                class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="flex justify-end mt-3" style="margin-top: 16px;">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition cursor-pointer">
                        <i class="fas fa-save text-xs"></i>
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>

        {{-- Card 2: Ganti Password --}}
        <div class="bg-white shadow-md rounded-2xl border border-slate-200 p-6 h-fit">
            <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <i class="fas fa-lock"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">Ubah Password</h3>
                    <p class="text-xs text-slate-500">Gunakan password minimal 6 karakter demi keamanan</p>
                </div>
            </div>

            @if(session('success_password'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-2.5 text-sm">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span>{{ session('success_password') }}</span>
                </div>
            @endif

            <form action="{{ route('profile.password') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                {{-- Password Lama --}}
                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Password Lama
                    </label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">
                    @error('current_password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Baru --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Password Baru
                    </label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">
                    @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password Baru --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-slate-500 transition">
                </div>

                <div class="flex justify-end mt-3" style="margin-top: 16px;">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition cursor-pointer">
                        <i class="fas fa-key text-xs"></i>
                        Update Password
                    </button>
                </div>
            </form>
        </div>

    </div>

</x-layouts.app>