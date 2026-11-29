@extends('layouts.app')

@section('title', 'Daftar Akun Baru - SIDAPUR')

@section('content')
<section class="w-full bg-[#EAEFE8] py-16 sm:py-24 flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        
        <div class="bg-white p-8 sm:p-10 rounded-2xl border border-[#DEE4DC] shadow-sm space-y-6">
            
            <div class="text-center space-y-2">
                <div class="w-12 h-12 rounded-xl bg-[#2A6046] text-white flex items-center justify-center mx-auto shadow-sm">
                    <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v2"></path>
                        <path d="M7 3v2"></path>
                        <path d="M17 3v2"></path>
                        <path d="M2 10h20a10 10 0 0 1-20 0z"></path>
                        <path d="M6 19h12"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-black text-[#1F3B2E] tracking-tight">Daftar Akun SIDAPUR</h1>
                <p class="text-xs sm:text-sm text-[#5F6A64]">
                    Buat akun untuk mulai bergotong-royong berbagi atau mengajukan bantuan pangan.
                </p>
            </div>

            @if ($errors->any())
                <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="flex items-center gap-1.5 font-medium">
                            <span>•</span> {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai identitas"
                        class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">Nomor WhatsApp</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="0812 3456 7890"
                        class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F3B2E]">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-3 bg-[#F4F7F3] border border-[#DEE4DC] rounded-xl text-sm focus:outline-none focus:border-[#2A6046] transition">
                </div>

                <button type="submit" class="w-full py-3.5 bg-[#2A6046] hover:bg-[#1F3B2E] text-white text-[15px] font-bold rounded-xl shadow-sm transition">
                    Daftar Sekarang
                </button>
            </form>

            <div class="pt-4 border-t border-[#DEE4DC] text-center text-xs text-[#5F6A64]">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-bold text-[#2A6046] hover:underline">Masuk ke sini</a>
            </div>

        </div>

    </div>
</section>
@endsection
