@extends('layouts.app')

@section('title', 'Masuk ke Portal - CargoTrace')

@section('content')
<div class="min-h-[88vh] relative flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-900 overflow-hidden">
    
    <!-- LATAR BELAKANG MARITIM JERNIH & TERANG (CONTAINER TERMINAL AT DUSK) -->
    <div class="absolute inset-0 z-0 pointer-events-none select-none">
        <img 
            src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1920&q=80" 
            alt="Cargo Vessel Background" 
            class="w-full h-full object-cover opacity-80 scale-105"
        >
        <!-- Soft Ocean Overlay (Gambar Tetap Jelas Terlihat) -->
        <div class="absolute inset-0 bg-slate-950/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/40"></div>
    </div>

    <!-- KARTU LOGIN FROSTED GLASS ELEGAN -->
    <div class="relative z-10 max-w-md w-full space-y-6 backdrop-blur-2xl bg-slate-950/85 p-8 rounded-3xl border border-slate-700/70 shadow-[0_20px_60px_rgba(0,0,0,0.6)] text-white ring-1 ring-white/10">
        
        <!-- Header Brand -->
        <div class="text-center">
            <div class="w-13 h-13 rounded-2xl bg-gradient-to-tr from-sky-500 to-cyan-400 mx-auto flex items-center justify-center shadow-lg shadow-sky-500/30 ring-1 ring-white/20 mb-4 p-3">
                <svg class="w-7 h-7 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full bg-sky-500/10 border border-sky-400/30 text-sky-400 text-[10px] font-mono font-bold mb-2 uppercase tracking-wider">
                <span>● Portal Operasional Terproteksi</span>
            </div>
            <h2 class="text-2xl font-extrabold text-white tracking-tight">CargoTrace Login</h2>
            <p class="text-xs text-slate-400 mt-1">Masuk untuk mengelola kargo, armada maritim, dan analitik.</p>
        </div>

        <!-- FORM LOGIN -->
        <form class="mt-6 space-y-4" action="{{ route('login.post', [], false) }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="p-3 bg-rose-500/15 border border-rose-500/30 rounded-xl text-rose-300 text-xs font-medium flex items-center space-x-2">
                    <svg class="w-4 h-4 text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1 font-mono">Alamat Email</label>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    value="{{ old('email') }}" 
                    required 
                    placeholder="nama@cargotrace.com"
                    class="w-full px-4 py-3 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1 font-mono">Kata Sandi</label>
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    required 
                    placeholder="••••••••"
                    class="w-full px-4 py-3 bg-slate-950/80 border border-slate-700/80 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition"
                >
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center text-slate-400 cursor-pointer hover:text-slate-200">
                    <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-950 text-sky-500 focus:ring-sky-500 mr-2">
                    Ingat sesi saya
                </label>
                <span class="text-slate-500 font-mono text-[11px]">Default: password123</span>
            </div>

            <button 
                type="submit" 
                class="w-full py-3.5 px-4 bg-gradient-to-r from-sky-500 to-cyan-500 hover:from-sky-600 hover:to-cyan-600 text-slate-950 font-extrabold rounded-xl shadow-lg shadow-sky-500/25 transition duration-200 text-sm flex items-center justify-center space-x-2 cursor-pointer"
            >
                <span>Masuk ke Dashboard</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </form>

        <!-- AKUN DEMO KLIK-CEPAT (KHUSUS PENGUJIAN SIDANG DOSEN) -->
        <div class="pt-5 border-t border-slate-800">
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 text-center mb-2.5 font-mono">
                Akun Demo Cepat (Klik untuk Isi Otomatis):
            </p>
            <div class="grid grid-cols-3 gap-2 text-xs">
                <button type="button" onclick="fillLogin('admin@cargotrace.com')" class="p-2 text-center rounded-xl bg-slate-950/70 hover:bg-sky-500/15 hover:text-sky-300 border border-slate-800 hover:border-sky-500/40 transition cursor-pointer">
                    <strong class="block text-[11px] text-white">Admin</strong>
                    <span class="text-[9px] text-sky-400 font-mono">Semua Akses</span>
                </button>
                <button type="button" onclick="fillLogin('operator@cargotrace.com')" class="p-2 text-center rounded-xl bg-slate-950/70 hover:bg-sky-500/15 hover:text-sky-300 border border-slate-800 hover:border-sky-500/40 transition cursor-pointer">
                    <strong class="block text-[11px] text-white">Operator</strong>
                    <span class="text-[9px] text-emerald-400 font-mono">Terminal JICT</span>
                </button>
                <button type="button" onclick="fillLogin('customer@cargotrace.com')" class="p-2 text-center rounded-xl bg-slate-950/70 hover:bg-sky-500/15 hover:text-sky-300 border border-slate-800 hover:border-sky-500/40 transition cursor-pointer">
                    <strong class="block text-[11px] text-white">Customer</strong>
                    <span class="text-[9px] text-indigo-400 font-mono">PT Nusantara</span>
                </button>
            </div>
        </div>

    </div>
</div>

<script>
function fillLogin(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password123';
}
</script>
@endsection