@extends('layouts.app')

@section('title', 'CargoTrace - Pelacakan Kargo Maritim Global')

@section('content')
<!-- HERO & SEARCH SECTION WITH MARITIME SATELLITE TELEMETRY BACKDROP -->
<section class="relative bg-slate-900 text-white pt-14 pb-24 px-4 sm:px-6 lg:px-8 border-b border-slate-800/80 overflow-hidden">
    
    <!-- Atmospheric Maritime Background Image (Jernih & Terang) -->
    <div class="absolute inset-0 z-0 pointer-events-none select-none">
        <img 
            src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80" 
            alt="Cargo Ship Oceanic Route" 
            class="w-full h-full object-cover opacity-80 scale-105"
        >
        <!-- Soft Overlay: Kapal Kontainer & Samudra Biru Terlihat Jelas -->
        <div class="absolute inset-0 bg-slate-950/40"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/40 via-transparent to-slate-950/85"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto text-center">
        
        <!-- Badge Status Sistem -->
        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-slate-950/70 border border-sky-400/40 text-sky-300 text-xs font-semibold mb-6 shadow-md backdrop-blur-md">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
            <span class="font-mono text-[11px] tracking-wide">Sistem Pemantauan Armada Maritim Terbuka (AIS & GPS Telemetry)</span>
        </div>

        <h1 class="text-3xl sm:text-5xl font-black tracking-tight mb-4 leading-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.85)]">
            Lacak Perjalanan Kargo Maritim <br class="hidden sm:inline">
            <span class="bg-gradient-to-r from-sky-400 via-cyan-300 to-teal-300 bg-clip-text text-transparent">
                Secara Real-Time & Transparan
            </span>
        </h1>
        
        <p class="text-slate-100 text-sm sm:text-base mb-8 max-w-2xl mx-auto leading-relaxed drop-shadow-[0_1px_6px_rgba(0,0,0,0.85)] font-medium">
            Visibilitas penuh pengiriman peti kemas ekspor-impor antarpelabuhan dunia lengkap dengan integrasi cuaca satelit Open-Meteo dan deteksi deviasi rute.
        </p>

        <!-- FORM PENCARIAN NOMOR RESI DENGAN GLOWING BORDER -->
        <div class="backdrop-blur-xl bg-slate-950/85 p-3 sm:p-4 rounded-3xl border border-sky-500/40 shadow-[0_20px_50px_rgba(0,0,0,0.5)] max-w-2xl mx-auto ring-1 ring-white/10">
            <form action="{{ route('tracking.search', [], false) }}" method="POST" class="flex flex-col sm:flex-row gap-2.5">
                @csrf
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-sky-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        name="tracking_number" 
                        value="{{ old('tracking_number') }}"
                        placeholder="Masukkan nomor resi (contoh: CRG-2026-0001)" 
                        class="w-full pl-11 pr-4 py-3.5 bg-slate-950/80 text-white placeholder-slate-400 border border-slate-700/80 rounded-2xl focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent text-sm sm:text-base uppercase tracking-wider font-mono font-medium transition"
                        required
                        autofocus
                    >
                </div>
                <button 
                    type="submit" 
                    class="px-6 py-3.5 bg-gradient-to-r from-sky-500 to-cyan-500 hover:from-sky-600 hover:to-cyan-600 text-slate-950 font-extrabold rounded-2xl shadow-lg shadow-sky-500/30 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base flex-shrink-0 cursor-pointer"
                >
                    <span>Lacak Kargo</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </div>

        <!-- TOMBOL SAMPEL RESI DEMO (PINTASAN KHUSUS PENGUJIAN DOSEN) -->
        <div class="mt-6 flex flex-wrap items-center justify-center gap-2 text-xs">
            <span class="text-slate-400 font-mono text-[11px] font-semibold">Uji Coba Cepat (Sampel Riil):</span>
            
            <a href="{{ route('tracking.show', 'CRG-2026-0001') }}" class="px-2.5 py-1 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700/80 text-sky-300 font-mono transition flex items-center space-x-1.5 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>CRG-2026-0001 (Tepat Waktu)</span>
            </a>

            <a href="{{ route('tracking.show', 'CRG-2026-0002') }}" class="px-2.5 py-1 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700/80 text-amber-300 font-mono transition flex items-center space-x-1.5 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                <span>CRG-2026-0002 (Tertunda Badai)</span>
            </a>

            <a href="{{ route('tracking.show', 'CRG-2026-0003') }}" class="px-2.5 py-1 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700/80 text-amber-200 font-mono transition flex items-center space-x-1.5 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>CRG-2026-0003 (Bea Cukai)</span>
            </a>

            <a href="{{ route('tracking.show', 'CRG-2026-0004') }}" class="px-2.5 py-1 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700/80 text-emerald-300 font-mono transition flex items-center space-x-1.5 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                <span>CRG-2026-0004 (Selesai/Tiba)</span>
            </a>

            @php
                $cancelledSample = \App\Models\Shipment::where('current_status', 'CANCELLED')->first();
            @endphp
            @if($cancelledSample)
                <a href="{{ route('tracking.show', $cancelledSample->tracking_number) }}" class="px-2.5 py-1 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-rose-900/60 text-rose-300 font-mono transition flex items-center space-x-1.5 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    <span>{{ $cancelledSample->tracking_number }} (Dibatalkan Resmi)</span>
                </a>
            @endif
        </div>

    </div>
</section>

<!-- STATISTIK METRIK LOGISTIK MARITIM -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        
        <div class="bg-white p-5 rounded-2xl shadow-xl border border-slate-200/80 hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
            <div class="h-1 bg-slate-400 absolute top-0 left-0 right-0 group-hover:bg-slate-600 transition-colors"></div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Total Muatan Terdaftar</p>
            <p class="text-3xl font-black text-slate-900">{{ $stats['total_shipments'] }} <span class="text-xs font-semibold text-slate-400 uppercase">Kontainer</span></p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-xl border border-slate-200/80 hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
            <div class="h-1 bg-sky-500 absolute top-0 left-0 right-0 group-hover:bg-sky-400 transition-colors"></div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-sky-600 mb-1">Dalam Pelayaran</p>
            <p class="text-3xl font-black text-sky-600">{{ $stats['in_transit'] }} <span class="text-xs font-semibold text-slate-400 uppercase">Kapal Aktif</span></p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-xl border border-slate-200/80 hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
            <div class="h-1 bg-emerald-500 absolute top-0 left-0 right-0 group-hover:bg-emerald-400 transition-colors"></div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 mb-1">Selesai Diantar</p>
            <p class="text-3xl font-black text-emerald-600">{{ $stats['delivered'] }} <span class="text-xs font-semibold text-slate-400 uppercase">Berhasil Tiba</span></p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-xl border border-slate-200/80 hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
            <div class="h-1 bg-amber-500 absolute top-0 left-0 right-0 group-hover:bg-amber-400 transition-colors"></div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600 mb-1">Keterlambatan Terdeteksi</p>
            <p class="text-3xl font-black text-amber-600">{{ $stats['delayed'] }} <span class="text-xs font-semibold text-slate-400 uppercase">Perlu Pantauan</span></p>
        </div>

    </div>
</section>

<!-- DAFTAR PENGIRIMAN AKTIF DI SISTEM -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-full bg-sky-500 animate-pulse"></span>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Pengiriman Terkini Dalam Pelayaran</h2>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Status pelayaran kontainer maritim internasional yang sedang aktif dipantau via satelit AIS.</p>
        </div>
        <div class="flex items-center space-x-2 text-xs font-mono text-slate-400">
            <span>● 6 Muatan Terdaftar</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($featuredShipments as $item)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <!-- Header Card: Resi & Status -->
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-bold font-mono uppercase tracking-wider text-slate-400">Bill of Lading / Resi</span>
                            <p class="text-base sm:text-lg font-mono font-black text-slate-900 group-hover:text-sky-600 transition-colors">{{ $item->tracking_number }}</p>
                        </div>
                        
                        <!-- Status Badge (Slide 06 & 08) -->
                        <div class="text-right">
                            @if ($item->current_status === 'CANCELLED')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 flex items-center space-x-1 border border-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                    <span>CANCELLED</span>
                                </span>
                            @elseif ($item->current_status === 'DELIVERED')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center space-x-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    <span>DELIVERED</span>
                                </span>
                            @elseif ($item->current_status === 'IN_TRANSIT')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 flex items-center space-x-1 border border-sky-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-600 animate-ping"></span>
                                    <span>IN TRANSIT</span>
                                </span>
                            @elseif ($item->current_status === 'PICKED_UP')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 flex items-center space-x-1 border border-indigo-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                    <span>PICKED UP</span>
                                </span>
                            @elseif ($item->current_status === 'BOOKED')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 flex items-center space-x-1 border border-blue-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                    <span>BOOKED</span>
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800 flex items-center space-x-1 border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-600"></span>
                                    <span>CREATED</span>
                                </span>
                            @endif

                            @if ($item->delay_status === 'DELAYED')
                                <span class="inline-block mt-1 text-[9px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                                    ⚠️ DELAY (+{{ round($item->delay_duration_minutes / 60) }}h)
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Visual Rute Pelabuhan Antar-Samudra -->
                    <div class="py-4 space-y-3">
                        <div class="p-3 bg-slate-50/80 rounded-2xl border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <span class="w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-emerald-100"></span>
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-slate-400 block font-mono">Pelabuhan Asal</span>
                                    <p class="font-bold text-xs text-slate-900 leading-tight">{{ $item->origin->name }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-mono font-bold text-emerald-800 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-200">{{ $item->origin->code }}</span>
                        </div>

                        <div class="flex items-center justify-center -my-1">
                            <div class="flex items-center space-x-2 text-slate-300 text-xs font-mono">
                                <span>&bull;&bull;&bull;</span>
                                <span class="text-sky-500 font-bold">🚢 Rute Pelayaran Laut</span>
                                <span>&bull;&bull;&bull;</span>
                            </div>
                        </div>

                        <div class="p-3 bg-slate-50/80 rounded-2xl border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <span class="w-3 h-3 rounded-full bg-rose-500 ring-4 ring-rose-100"></span>
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-slate-400 block font-mono">Pelabuhan Tujuan</span>
                                    <p class="font-bold text-xs text-slate-900 leading-tight">{{ $item->destination->name }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-mono font-bold text-rose-800 bg-rose-50 px-2 py-1 rounded-lg border border-rose-200">{{ $item->destination->code }}</span>
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-500 pt-2 border-t border-slate-50">
                            <span>Armada: <strong class="text-slate-800">{{ $item->carrier->name }}</strong></span>
                            <span>Tipe: <strong class="text-slate-800">{{ $item->cargo_type }}</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Footer Card: Tombol Lacak -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-500 font-mono">
                        ETA: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($item->estimated_arrival)->translatedFormat('d M Y, H:i') }} WIB</strong>
                    </span>
                    <a href="{{ route('tracking.show', $item->tracking_number) }}" class="inline-flex items-center space-x-1.5 text-xs font-extrabold text-sky-600 hover:text-white bg-sky-50 hover:bg-sky-600 px-3.5 py-2 rounded-xl transition duration-200 shadow-sm">
                        <span>Lacak Posisi & Cuaca Live</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection