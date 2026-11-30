@extends('layouts.app')

@section('title', 'Tambah Armada Pelayaran Baru - CargoTrace')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('carriers.index') }}" class="inline-flex items-center text-xs font-bold text-sky-600 hover:text-sky-800 transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Carrier
        </a>
    </div>

    <!-- FORM CONTAINER -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Header Form -->
        <div class="p-6 bg-slate-900 text-white">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-sky-500 text-slate-950 font-black flex items-center justify-center">
                    <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight">Pendaftaran Armada / Maskapai Baru</h1>
                    <p class="text-xs text-slate-400 mt-0.5">Slide 05 & 12 • Tambahkan partner pelayaran atau maskapai kargo ke sistem</p>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <form action="{{ route('carriers.store', [], false) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- NOTIFIKASI ERROR VALIDASI -->
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-rose-900">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Mohon periksa kesalahan input berikut:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 pl-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <!-- Nama Maskapai / Armada -->
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Resmi Maskapai / Perusahaan Pelayaran <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        value="{{ old('name') }}" 
                        placeholder="Contoh: PT Pelayaran Nasional Indonesia (Pelni) atau CMA CGM" 
                        required 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 font-medium focus:outline-none focus:ring-2 focus:ring-sky-500"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">Nama lengkap perusahaan operator armada laut/udara yang diakui secara legal.</p>
                </div>

                <!-- Kode Resmi Armada (Unique) -->
                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kode Resmi Maskapai (Callsign) <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="code" 
                        id="code" 
                        value="{{ old('code') }}" 
                        placeholder="Contoh: PLN, GIA, CMA, ONE" 
                        required 
                        maxlength="10" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 font-mono font-bold uppercase focus:outline-none focus:ring-2 focus:ring-sky-500"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">Kode identifikasi standar (2-5 karakter kapital unik).</p>
                </div>

                <!-- Alamat Website -->
                <div>
                    <label for="website" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Alamat Website Resmi
                    </label>
                    <input 
                        type="url" 
                        name="website" 
                        id="website" 
                        value="{{ old('website') }}" 
                        placeholder="https://www.perusahaan.com" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 font-medium focus:outline-none focus:ring-2 focus:ring-sky-500"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">URL portal resmi perusahaan.</p>
                </div>

                <!-- Email Kontak Layanan -->
                <div>
                    <label for="contact_email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Email Customer Service / Operasional
                    </label>
                    <input 
                        type="email" 
                        name="contact_email" 
                        id="contact_email" 
                        value="{{ old('contact_email') }}" 
                        placeholder="cargo-ops@perusahaan.com" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 font-medium focus:outline-none focus:ring-2 focus:ring-sky-500"
                    >
                </div>

                <!-- Nomor Telepon Kontak -->
                <div>
                    <label for="contact_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        No. Telepon / Hotline 24 Jam
                    </label>
                    <input 
                        type="text" 
                        name="contact_phone" 
                        id="contact_phone" 
                        value="{{ old('contact_phone') }}" 
                        placeholder="+62 21 1500xxx" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 font-medium focus:outline-none focus:ring-2 focus:ring-sky-500"
                    >
                </div>

                <!-- Checkbox Status Aktif -->
                <div class="sm:col-span-2 pt-2">
                    <label class="flex items-center space-x-3 cursor-pointer select-none">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1" 
                            {{ old('is_active', '1') ? 'checked' : '' }} 
                            class="w-4 h-4 text-sky-600 rounded border-slate-300 focus:ring-sky-500"
                        >
                        <div>
                            <span class="text-xs font-bold text-slate-800">Status Armada Langsung Aktif</span>
                            <p class="text-[11px] text-slate-400">Jika dicentang, maskapai ini dapat langsung dipilih saat staf membuat pengiriman kargo baru.</p>
                        </div>
                    </label>
                </div>

            </div>

            <!-- Tombol Aksi Simpan -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('carriers.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Daftarkan Carrier Baru</span>
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
