@extends('layouts.app')

@section('title', 'Kelola Armada Pelayaran (Carriers) - CargoTrace')

@section('content')
<div class="flex min-h-[calc(100vh-4rem)] bg-slate-100">

    <!-- ========================================================================= -->
    <!-- 1. DARK LEFT SIDEBAR (KONSISTEN PERSIS SEPERTI DASHBOARD) -->
    <!-- ========================================================================= -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex-shrink-0 hidden md:flex flex-col justify-between border-r border-slate-800 select-none">
        <div>
            <!-- Header Brand Sidebar -->
            <div class="h-16 flex items-center px-6 border-b border-slate-800 space-x-3">
                <div class="w-8 h-8 rounded-lg bg-sky-500 flex items-center justify-center text-slate-950 font-black text-sm shadow-md shadow-sky-500/30">
                    <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                </div>
                <span class="font-extrabold text-lg text-white tracking-tight">CargoTrace</span>
            </div>

            <!-- Navigasi Menu Sidebar -->
            <nav class="p-4 space-y-1.5 text-xs font-semibold">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/60 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('dashboard') }}#recent-shipments" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/60 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span>Shipments</span>
                </a>

                <a href="{{ url('/') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/60 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    </svg>
                    <span>Live Tracking</span>
                </a>

                <a href="{{ route('dashboard', ['delay_status' => 'DELAYED']) }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/60 transition">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Exceptions</span>
                </a>

                <!-- MENU CARRIERS (AKTIF) -->
                <a href="{{ route('carriers.index') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl bg-slate-800 text-sky-400 font-bold border border-slate-700/60 shadow-sm transition">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Carriers</span>
                </a>

                <a href="{{ url('/api/v1/public/track/CRG-2026-0001') }}" target="_blank" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-sky-300 hover:bg-slate-800/60 transition">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>REST API Docs</span>
                </a>
            </nav>
        </div>

        <!-- Footer Sidebar -->
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center space-x-3 p-2 bg-slate-800/70 rounded-xl border border-slate-700/50">
                <div class="w-8 h-8 rounded-lg bg-sky-500/20 text-sky-400 flex items-center justify-center font-bold text-xs uppercase">
                    {{ substr($user->name, 0, 2) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-bold text-white truncate">{{ $user->name }}</p>
                    <p class="text-[10px] text-sky-400 uppercase font-mono tracking-wider">{{ $user->role }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ========================================================================= -->
    <!-- 2. MAIN CONTENT AREA -->
    <!-- ========================================================================= -->
    <main class="flex-grow p-4 sm:p-6 lg:p-8 space-y-6 overflow-x-hidden">

        <!-- HEADER & TOMBOL AKSI -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('dashboard') }}" class="text-xs font-bold text-sky-600 hover:underline flex items-center gap-1">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">Kelola Armada & Maskapai Pelayaran</h1>
                <p class="text-xs text-slate-500 mt-0.5">Slide 05 & 12 • Manajemen Operator Logistik Maritim Global (Carriers)</p>
            </div>

            <!-- Tombol Tambah Carrier Baru (Admin & Operator) -->
            @if($user->isAdmin() || $user->isOperator())
                <a href="{{ route('carriers.create') }}" class="inline-flex items-center space-x-1.5 px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs shadow-md shadow-sky-600/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>+ Tambah Carrier Baru</span>
                </a>
            @endif
        </div>

        <!-- NOTIFIKASI SUKSES / ERROR -->
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center space-x-2">
                <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center space-x-2">
                <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- 3 KARTU RINGKASAN ARMADA -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Maskapai</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Armada Aktif</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['active'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nonaktif / Ditangguhkan</p>
                    <p class="text-2xl font-extrabold text-slate-500 mt-1">{{ $stats['inactive'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- TABEL DATA CARRIERS & FILTER -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Operator Pelayaran</h2>
                    <p class="text-xs text-slate-400">Partner pengiriman kontainer resmi yang terintegrasi di CargoTrace</p>
                </div>

                <!-- Filter & Search Controls -->
                <form action="{{ route('carriers.index') }}" method="GET" class="flex flex-wrap items-center gap-2 text-xs">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari maskapai / kode..." 
                        class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-700 text-xs focus:ring-1 focus:ring-sky-500 w-44"
                    >

                    <select name="status" onchange="this.form.submit()" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-700 font-medium text-xs">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>

                    <button type="submit" class="px-3 py-1.5 bg-slate-900 text-white rounded-lg font-bold hover:bg-slate-800 transition">
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('carriers.index') }}" class="px-2 py-1.5 text-slate-400 hover:text-rose-600 font-semibold">Reset</a>
                    @endif
                </form>
            </div>

            <!-- TABEL CARRIERS -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-400 uppercase font-bold text-[10px] border-b border-slate-200 tracking-wider">
                            <th class="py-3 px-5">Nama Armada / Maskapai</th>
                            <th class="py-3 px-5">Kode Resmi</th>
                            <th class="py-3 px-5">Kontak & Website</th>
                            <th class="py-3 px-5 text-center">Total Kargo Aktif</th>
                            <th class="py-3 px-5">Status Operasional</th>
                            <th class="py-3 px-5 text-right">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-600">
                        @forelse($carriers as $carrier)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 font-black text-xs flex items-center justify-center uppercase shadow-sm">
                                            {{ substr($carrier->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 text-sm">{{ $carrier->name }}</p>
                                            <p class="text-[11px] text-slate-400 font-mono">ID: #CR-{{ str_pad($carrier->id, 3, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-5">
                                    <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 rounded-md font-mono font-bold text-slate-800 text-xs">
                                        {{ $carrier->code }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-5 space-y-0.5">
                                    @if($carrier->website)
                                        <div>
                                            <a href="{{ $carrier->website }}" target="_blank" class="text-sky-600 hover:underline flex items-center gap-1 font-semibold">
                                                <span>{{ parse_url($carrier->website, PHP_URL_HOST) ?? $carrier->website }}</span>
                                                <svg class="w-3 h-3 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                            </a>
                                        </div>
                                    @endif
                                    @if($carrier->contact_email)
                                        <p class="text-slate-400 text-[11px]">{{ $carrier->contact_email }}</p>
                                    @endif
                                    @if(! $carrier->website && ! $carrier->contact_email)
                                        <span class="text-slate-300 italic">- Tidak ada info -</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-xs">
                                        {{ $carrier->shipments_count }} Kontainer
                                    </span>
                                </td>

                                <td class="py-3.5 px-5">
                                    @if($carrier->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-500 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                                            NONAKTIF
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right">
                                    @if($user->isAdmin() || $user->isOperator())
                                        <div class="flex items-center justify-end space-x-2">
                                            <!-- Tombol Edit -->
                                            <a href="{{ route('carriers.edit', $carrier->id) }}" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-bold text-[11px] transition">
                                                Edit
                                            </a>

                                            <!-- Tombol Toggle Status -->
                                            <form action="{{ route('carriers.toggle', $carrier->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg font-bold text-[11px] transition {{ $carrier->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200' }}">
                                                    {{ $carrier->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <!-- Tombol Hapus (Hanya Admin dan hanya jika 0 shipments) -->
                                            @if($user->isAdmin() && $carrier->shipments_count === 0)
                                                <form action="{{ route('carriers.destroy', $carrier->id) }}" method="POST" onsubmit="return confirm('Hapus armada ini permanen?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg font-bold text-[11px] transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-slate-300 italic text-[11px]">View only</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Belum ada data maskapai pelayaran yang cocok dengan pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            @if($carriers->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $carriers->links() }}
                </div>
            @endif

        </div>

    </main>

</div>
@endsection
