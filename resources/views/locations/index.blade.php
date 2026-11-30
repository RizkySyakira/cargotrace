@extends('layouts.app')

@section('title', 'Kelola Pelabuhan & Terminal Maritim (Locations) - CargoTrace')

@section('content')
<div class="flex min-h-[calc(100vh-4rem)] bg-slate-100">

    <!-- ========================================================================= -->
    <!-- 1. SIDEBAR NAVIGASI KIRI MODERN & KONSISTEN (SLIDE 05 & 10) -->
    <!-- ========================================================================= -->
    @include('layouts.sidebar', ['active' => 'locations'])

    <!-- ========================================================================= -->
    <!-- 2. KONTEN UTAMA: DAFTAR PELABUHAN & TERMINAL LOGISTIK -->
    <!-- ========================================================================= -->
    <main class="flex-1 p-6 sm:p-8 max-w-7xl mx-auto w-full space-y-6">

        <!-- HEADER HALAMAN & TOMBOL TAMBAH PELABUHAN -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
            <div>
                <div class="flex items-center space-x-2 text-xs font-bold uppercase tracking-wider text-sky-600 mb-1">
                    <span>Manajemen Infrastruktur &bull; Slide 05 & 12</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Jaringan Pelabuhan & Terminal Hub
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Kelola simpul pelabuhan internasional, koordinat geospasial Leaflet.js, dan kode resmi UN/LOCODE.
                </p>
            </div>

            @if($user->isAdmin() || $user->isOperator())
                <a href="{{ route('locations.create') }}" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-md shadow-sky-600/20 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Daftarkan Pelabuhan Baru</span>
                </a>
            @endif
        </div>

        <!-- NOTIFIKASI SUKSES / ERROR FLASH MESSAGE -->
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-2xl shadow-sm flex items-center justify-between text-xs text-emerald-800">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-2xl shadow-sm flex items-center justify-between text-xs text-rose-800">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- 4 KARTU STATISTIK PELABUHAN & HUB (SLIDE 10) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border-t-4 border-t-slate-700">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 font-mono">Total Simpul Lokasi</span>
                <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</p>
                <span class="text-[10px] text-slate-400 font-mono">Jaringan global aktif & nonaktif</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border-t-4 border-t-emerald-500">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 font-mono">Pelabuhan Aktif</span>
                <p class="text-2xl sm:text-3xl font-black text-emerald-600 mt-1">{{ $stats['active'] }}</p>
                <span class="text-[10px] text-emerald-600 font-mono">Dapat dipilih pada rute kargo</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border-t-4 border-t-sky-500">
                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-600 font-mono">Pelabuhan Laut (Seaports)</span>
                <p class="text-2xl sm:text-3xl font-black text-sky-600 mt-1">{{ $stats['ports'] }}</p>
                <span class="text-[10px] text-slate-400 font-mono">Dermaga sandar kontainer</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 border-t-4 border-t-rose-500">
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600 font-mono">Nonaktif / Pemeliharaan</span>
                <p class="text-2xl sm:text-3xl font-black text-slate-600 mt-1">{{ $stats['inactive'] }}</p>
                <span class="text-[10px] text-rose-400 font-mono">Dermaga ditutup sementara</span>
            </div>
        </div>

        <!-- FORM PENCARIAN & FILTER TABEL -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
            <form action="{{ route('locations.index', [], false) }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                
                <div class="sm:col-span-5 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pelabuhan, kode UN/LOCODE, kota, atau negara..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <div class="sm:col-span-3">
                    <select name="type" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Semua Jenis Simpul --</option>
                        <option value="port" {{ request('type') === 'port' ? 'selected' : '' }}>Pelabuhan Laut (Port)</option>
                        <option value="terminal" {{ request('type') === 'terminal' ? 'selected' : '' }}>Terminal Kontainer</option>
                        <option value="hub" {{ request('type') === 'hub' ? 'selected' : '' }}>Hub Logistik</option>
                        <option value="warehouse" {{ request('type') === 'warehouse' ? 'selected' : '' }}>Gudang / Warehouse</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Semua Status --</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Hanya Nonaktif</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center space-x-2">
                    <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'type', 'status']))
                        <a href="{{ route('locations.index') }}" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 transition" title="Reset Filter">
                            ✕
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- TABEL DATA PELABUHAN & TERMINAL -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="py-3 px-4">Kode UN/LOCODE</th>
                            <th class="py-3 px-4">Nama Pelabuhan / Simpul</th>
                            <th class="py-3 px-4">Kota & Negara</th>
                            <th class="py-3 px-4">Koordinat GPS Leaflet</th>
                            <th class="py-3 px-4 text-center">Kargo Aktif</th>
                            <th class="py-3 px-4 text-center">Status Operasi</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($locations as $loc)
                            <tr class="hover:bg-slate-50/60 transition">
                                
                                <!-- Kode UN/LOCODE -->
                                <td class="py-3 px-4 font-mono font-bold text-sky-700">
                                    <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200">
                                        {{ $loc->code }}
                                    </span>
                                </td>

                                <!-- Nama & Tipe -->
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-900">{{ $loc->name }}</p>
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider">{{ $loc->type }}</span>
                                </td>

                                <!-- Kota & Negara -->
                                <td class="py-3 px-4 font-medium text-slate-600">
                                    <p>{{ $loc->city }}</p>
                                    <span class="text-[11px] text-slate-400 font-bold uppercase">{{ $loc->country }}</span>
                                </td>

                                <!-- Koordinat Geospasial -->
                                <td class="py-3 px-4 font-mono text-[11px] text-slate-500">
                                    <div class="flex items-center space-x-1">
                                        <span>Lat: {{ number_format($loc->latitude, 4) }}, Lng: {{ number_format($loc->longitude, 4) }}</span>
                                    </div>
                                    <a href="https://www.openstreetmap.org/?mlat={{ $loc->latitude }}&mlon={{ $loc->longitude }}#map=12/{{ $loc->latitude }}/{{ $loc->longitude }}" target="_blank" class="text-[10px] text-sky-600 hover:underline">
                                        Lihat di Peta &rarr;
                                    </a>
                                </td>

                                <!-- Riwayat Kargo (Outbound + Inbound) -->
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700" title="Kargo Asal: {{ $loc->outbound_shipments_count }} | Kargo Tujuan: {{ $loc->inbound_shipments_count }}">
                                        {{ $loc->outbound_shipments_count + $loc->inbound_shipments_count }} Kontainer
                                    </span>
                                </td>

                                <!-- Status Operasi -->
                                <td class="py-3 px-4 text-center">
                                    @if ($loc->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                                            NONAKTIF
                                        </span>
                                    @endif
                                </td>

                                <!-- Tombol Aksi -->
                                <td class="py-3 px-4 text-right space-x-1">
                                    @if ($user->isAdmin() || $user->isOperator())
                                        <!-- Edit -->
                                        <a href="{{ route('locations.edit', $loc->id) }}" class="p-1.5 text-slate-500 hover:text-sky-600 rounded-lg hover:bg-slate-100 transition inline-block" title="Edit Data Pelabuhan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>

                                        <!-- Toggle Status -->
                                        <form action="{{ route('locations.toggle', $loc->id, false) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="p-1.5 text-slate-500 hover:text-amber-600 rounded-lg hover:bg-slate-100 transition cursor-pointer" title="{{ $loc->is_active ? 'Nonaktifkan Pelabuhan' : 'Aktifkan Pelabuhan' }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                            </button>
                                        </form>

                                        <!-- Hapus (Khusus Admin) -->
                                        @if($user->isAdmin())
                                            <form action="{{ route('locations.destroy', $loc->id, false) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelabuhan {{ $loc->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100 transition cursor-pointer" title="Hapus Pelabuhan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Tidak ada data pelabuhan yang sesuai dengan kriteria filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="p-4 border-t border-slate-100">
                {{ $locations->links() }}
            </div>
        </div>

    </main>
</div>
@endsection
