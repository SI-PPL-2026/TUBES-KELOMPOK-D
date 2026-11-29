@extends('layouts.app')

@section('title', 'Kelola Akun - SIDAPUR')

@section('content')

<!-- Header & Breadcrumb -->
<section class="w-full bg-[#EAEFE8] pt-10 pb-14 border-b border-[#DEE4DC]">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-[#5F6A64]">
            <a href="{{ route('home') }}" class="hover:text-[#2A6046] transition">Beranda</a>
            <span>›</span>
            <span class="font-bold text-[#2A6046]">Kelola Akun</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="text-xs font-black tracking-widest text-[#2A6046] uppercase">
                    PENGATURAN PROFIL & AKUN
                </span>
                <h1 class="text-3xl sm:text-4xl font-black text-[#1F3B2E] tracking-tight">
                    Kelola Akun Anda
                </h1>
                <p class="text-sm sm:text-base text-[#5F6A64]">
                    Perbarui data identitas, informasi kontak, dan keamanan akun SIDAPUR Anda.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('aid.create') }}" class="px-5 py-2.5 bg-white border border-[#DEE4DC] hover:border-[#2A6046] text-[#2A6046] text-xs font-bold rounded-xl transition shadow-sm flex items-center gap-2">
                    <i data-lucide="utensils" class="w-4 h-4"></i>
                    <span>Ajukan Bantuan</span>
                </a>
                <a href="{{ route('donation.create') }}" class="px-5 py-2.5 bg-[#2A6046] hover:bg-[#1F3B2E] text-white text-xs font-bold rounded-xl transition shadow-sm flex items-center gap-2">
                    <i data-lucide="heart" class="w-4 h-4"></i>
                    <span>Bantu Donasi</span>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Konten Utama Kelola Akun -->
<section class="w-full bg-white py-12 sm:py-16">
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Error & Validation Messages -->
        @if ($errors->any())
            <div class="mb-8 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-sm space-y-1">
                <p class="font-black flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                    <span>Terdapat beberapa kesalahan input:</span>
                </p>
                <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700 pl-7">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Kartu Ringkasan Akun -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Kartu Identitas Profil -->
                <div class="bg-[#F4F7F3] p-6 rounded-2xl border border-[#DEE4DC] space-y-5">
                    <div class="text-center space-y-3">
                        <!-- Avatar -->
                        <div class="relative w-24 h-24 mx-auto">
                            @if($user->profile_photo)
                                <img src="{{ $user->profile_photo }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md mx-auto">
                            @else
                                <div class="w-24 h-24 rounded-full bg-[#2A6046] text-white font-black text-2xl flex items-center justify-center uppercase shadow-md mx-auto border-4 border-white">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                            <span class="absolute bottom-1 right-1 w-5 h-5 bg-emerald-500 border-2 border-white rounded-full" title="Akun Aktif"></span>
                        </div>

                        <div>
                            <h3 class="text-xl font-black text-[#1F3B2E]">{{ $user->name }}</h3>
                            <p class="text-xs text-[#5F6A64] mt-0.5">{{ $user->email }}</p>
                        </div>

                        <!-- Badge Peran -->
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAEFE8] border border-[#DEE4DC] text-xs font-bold text-[#2A6046] uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-[#2A6046]"></span>
                            <span>Peran: {{ $user->role ?? 'Pengguna' }}</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#DEE4DC] space-y-2.5 text-xs text-[#5F6A64]">
                        <div class="flex items-center justify-between">
                            <span>Status Akun:</span>
                            <span class="font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md capitalize">
                                {{ $user->status ?? 'Active' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Nomor WhatsApp:</span>
                            <span class="font-bold text-[#1F3B2E]">{{ $user->phone ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Perguruan Tinggi:</span>
                            <span class="font-bold text-[#1F3B2E] text-right truncate max-w-[160px]" title="{{ $user->university }}">
                                {{ $user->university ?? 'Belum diisi' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>NIM Mahasiswa:</span>
                            <span class="font-bold text-[#1F3B2E]">{{ $user->student_id ?? 'Belum diisi' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Bergabung Sejak:</span>
                            <span class="font-bold text-[#1F3B2E]">
                                {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                            </span>
                        </div>
                    </div>

                    <!-- Tombol Keluar Cepat -->
                    <form action="{{ route('logout') }}" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Keluar dari Akun</span>
                        </button>
                    </form>
                </div>

                <!-- Statistik Aktivitas Akun -->
                <div class="bg-white p-6 rounded-2xl border border-[#DEE4DC] space-y-4">
                    <h4 class="text-sm font-black text-[#1F3B2E] uppercase tracking-wider">Aktivitas Saya</h4>
                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="p-3 bg-[#F4F7F3] rounded-xl border border-[#DEE4DC]">
                            <p class="text-xl font-black text-[#2A6046]">{{ $stats['aid_requests'] ?? 0 }}</p>
                            <p class="text-[11px] text-[#5F6A64] mt-0.5">Pengajuan Bantuan</p>
                        </div>
                        <div class="p-3 bg-[#F4F7F3] rounded-xl border border-[#DEE4DC]">
                            <p class="text-xl font-black text-[#2A6046]">{{ $stats['donations'] ?? 0 }}</p>
                            <p class="text-[11px] text-[#5F6A64] mt-0.5">Riwayat Donasi</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Form CRUD Kelola Akun -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- KARTU 1: Edit Informasi Profil (UPDATE) -->
                <div class="bg-white p-7 sm:p-8 rounded-2xl border border-[#DEE4DC] shadow-sm space-y-6">
                    <div class="border-b border-[#DEE4DC] pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-[#1F3B2E]">Informasi Pribadi & Kontak</h3>
                            <p class="text-xs text-[#5F6A64] mt-0.5">Perbarui informasi data diri dan kontak akun Anda.</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#EAEFE8] text-[#2A6046] flex items-center justify-center">
                            <i data-lucide="user-pen" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <!-- Ganti Foto Profil -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                Foto Profil (Opsional)
                            </label>
                            <div class="flex items-center gap-4">
                                <div id="avatar-live-preview-wrapper" class="hidden flex-shrink-0">
                                    <img id="avatar-live-preview" src="#" alt="Preview Foto" class="w-14 h-14 rounded-full object-cover border-2 border-[#2A6046] shadow-sm">
                                </div>
                                <input type="file" name="profile_photo" id="profile-photo-input" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    class="w-full text-xs text-[#5F6A64] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EAEFE8] file:text-[#2A6046] hover:file:bg-[#DEE4DC] file:transition cursor-pointer border border-[#DEE4DC] rounded-xl p-2 bg-[#F4F7F3]">
                            </div>
                            <span id="profile-photo-hint" class="text-[11px] text-[#5F6A64] block">Format yang didukung: JPG, PNG, atau WEBP. Maks 2 MB.</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Nama Lengkap -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                    class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                            </div>

                            <!-- Alamat Email -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                    Alamat Email <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                    class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                            </div>
                        </div>

                        <!-- Nomor WhatsApp -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                Nomor WhatsApp / Telepon <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="Contoh: 081234567890"
                                class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                        </div>

                        <!-- Data Mahasiswa (Universitas & NIM) -->
                        <div class="p-4 bg-[#F4F7F3] rounded-xl border border-[#DEE4DC] space-y-4">
                            <div class="flex items-center gap-2">
                                <i data-lucide="graduation-cap" class="w-4 h-4 text-[#2A6046]"></i>
                                <span class="text-xs font-black text-[#1F3B2E] uppercase tracking-wider">Identitas Mahasiswa (Untuk Pengajuan Bantuan)</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="block text-[11px] font-bold uppercase text-[#5F6A64]">
                                        Perguruan Tinggi
                                    </label>
                                    <select name="university" class="w-full px-3.5 py-2.5 bg-white border border-[#DEE4DC] rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#2A6046] transition">
                                        <option value="">-- Pilih Kampus --</option>
                                        @foreach($campuses as $campus)
                                            <option value="{{ $campus }}" {{ old('university', $user->university) === $campus ? 'selected' : '' }}>
                                                {{ $campus }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-[11px] font-bold uppercase text-[#5F6A64]">
                                        NIM (Nomor Induk)
                                    </label>
                                    <input type="text" name="student_id" value="{{ old('student_id', $user->student_id) }}" placeholder="Contoh: F1D022001"
                                        class="w-full px-3.5 py-2.5 bg-white border border-[#DEE4DC] rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#2A6046] transition">
                                </div>
                            </div>
                        </div>

                        <!-- Alamat Domisili -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                Alamat Domisili / Kos Saat Ini
                            </label>
                            <textarea name="address" rows="3" placeholder="Alamat kos / tempat tinggal Anda di Purwokerto atau Purbalingga..."
                                class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="px-6 py-3 bg-[#2A6046] hover:bg-[#1F3B2E] text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-sm flex items-center gap-2">
                                <i data-lucide="check" class="w-4 h-4"></i>
                                <span>Simpan Perubahan Profil</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- KARTU 2: Ganti Kata Sandi (UPDATE PASSWORD) -->
                <div class="bg-white p-7 sm:p-8 rounded-2xl border border-[#DEE4DC] shadow-sm space-y-6">
                    <div class="border-b border-[#DEE4DC] pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-[#1F3B2E]">Ubah Kata Sandi</h3>
                            <p class="text-xs text-[#5F6A64] mt-0.5">Pastikan kata sandi Anda kuat untuk mengamankan akun.</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#EAEFE8] text-[#2A6046] flex items-center justify-center">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <!-- Password Saat Ini -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" name="current_password" required placeholder="Masukkan kata sandi lama Anda"
                                class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Password Baru -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                    Kata Sandi Baru <span class="text-rose-500">*</span>
                                </label>
                                <input type="password" name="password" required placeholder="Minimal 6 karakter"
                                    class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                            </div>

                            <!-- Konfirmasi Password Baru -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">
                                    Ulangi Kata Sandi Baru <span class="text-rose-500">*</span>
                                </label>
                                <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi baru"
                                    class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="px-6 py-3 bg-[#2A6046] hover:bg-[#1F3B2E] text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-sm flex items-center gap-2">
                                <i data-lucide="key-round" class="w-4 h-4"></i>
                                <span>Perbarui Kata Sandi</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- KARTU 3: Zona Bahaya / Hapus Akun (DELETE) -->
                <div class="bg-white p-7 sm:p-8 rounded-2xl border border-rose-200 shadow-sm space-y-6">
                    <div class="border-b border-rose-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-black text-rose-700">Zona Bahaya (Hapus Akun)</h3>
                            <p class="text-xs text-[#5F6A64] mt-0.5">Penghapusan akun bersifat permanen dan tidak dapat dibatalkan.</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <div class="p-4 bg-rose-50/70 rounded-xl border border-rose-200 text-xs text-rose-900 leading-relaxed">
                        Jika Anda menghapus akun ini, semua riwayat data identitas, preferensi, dan akses login Anda di sistem SIDAPUR akan dihapus secara permanen. Mohon berhati-hati sebelum melanjutkan.
                    </div>

                    <button type="button" onclick="document.getElementById('modal-delete-account').classList.remove('hidden')" class="px-6 py-3 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-sm flex items-center gap-2">
                        <i data-lucide="user-x" class="w-4 h-4"></i>
                        <span>Hapus Akun Saya</span>
                    </button>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- Modal Konfirmasi Hapus Akun -->
<div id="modal-delete-account" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white max-w-md w-full rounded-2xl border border-[#DEE4DC] p-6 sm:p-8 shadow-2xl space-y-5 animate-in fade-in zoom-in duration-150">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <h3 class="text-xl font-black text-[#1F3B2E]">Konfirmasi Hapus Akun</h3>
            <p class="text-xs text-[#5F6A64]">
                Apakah Anda benar-benar yakin ingin menghapus akun SIDAPUR ini? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form action="{{ route('profile.destroy') }}" method="POST" class="space-y-4">
            @csrf
            @method('DELETE')

            <div class="space-y-1.5">
                <label class="block text-xs font-bold uppercase text-[#1F3B2E]">
                    Masukkan Kata Sandi untuk Konfirmasi <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password_delete" required placeholder="Kata sandi akun Anda"
                    class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-rose-500 transition">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modal-delete-account').classList.add('hidden')" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-[#5F6A64] text-xs font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow flex items-center gap-1.5">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Ya, Hapus Akun</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const photoInput = document.getElementById('profile-photo-input');
    const previewWrapper = document.getElementById('avatar-live-preview-wrapper');
    const previewImg = document.getElementById('avatar-live-preview');
    const photoHint = document.getElementById('profile-photo-hint');

    if (photoInput) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    previewWrapper.classList.remove('hidden');
                    photoHint.textContent = 'Foto "' + file.name + '" siap disimpan. Klik "Simpan Perubahan Profil" di bawah.';
                    photoHint.classList.remove('text-[#5F6A64]');
                    photoHint.classList.add('text-[#2A6046]', 'font-bold');
                };
                reader.readAsDataURL(file);
            }
        });
    }
</script>
@endpush

@endsection
