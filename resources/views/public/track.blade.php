@extends('layouts.app')

@section('title', 'Lacak Kargo: ' . $shipment->tracking_number . ' - CargoTrace')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- MARITIME CORRIDOR ROUTE BANNER (SLIDE 05 & 09) -->
    <div class="mb-6 p-4 sm:p-5 bg-slate-950 rounded-3xl border border-sky-800/50 shadow-xl text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 relative overflow-hidden ring-1 ring-white/10">
        <!-- Background Citra Kapal Maritim -->
        <div class="absolute inset-0 pointer-events-none select-none z-0">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80" alt="Vessel Route" class="w-full h-full object-cover opacity-40 scale-105">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-950/70 to-slate-950/90"></div>
        </div>
        <div class="absolute -right-12 -top-12 w-48 h-48 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="flex items-center space-x-3.5 relative z-10">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-sky-500 to-cyan-400 text-slate-950 flex items-center justify-center text-xl flex-shrink-0 shadow-lg shadow-sky-500/30">
                🚢
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <span class="text-xs uppercase font-mono font-bold tracking-wider text-sky-400">Koridor Maritim Internasional</span>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 border border-slate-700">AIS Satellite Telemetry Active</span>
                </div>
                <div class="flex flex-wrap items-center gap-2 mt-1">
                    <span class="font-black text-sm sm:text-base text-white">{{ $shipment->origin->name }} ({{ $shipment->origin->code }})</span>
                    <span class="text-sky-400 text-xs font-mono font-bold">&rarr;&bull;&bull;&bull;&rarr;</span>
                    <span class="font-black text-sm sm:text-base text-white">{{ $shipment->destination->name }} ({{ $shipment->destination->code }})</span>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-3 text-xs font-mono border-t sm:border-t-0 sm:border-l border-slate-800 pt-3 sm:pt-0 sm:pl-5 relative z-10 flex-shrink-0">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 block font-mono">Armada Pelayaran</span>
                <span class="font-bold text-white text-xs sm:text-sm">{{ $shipment->carrier->name }}</span>
            </div>
            <span class="px-2.5 py-1 rounded-xl bg-sky-500/20 text-sky-300 font-extrabold text-xs border border-sky-500/30 font-mono">
                {{ $shipment->carrier->code }}
            </span>
        </div>
    </div>

    <!-- TOMBOL KEMBALI & HEADER RESI -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('tracking.index') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-sky-600 hover:text-sky-800 transition mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>&larr; Lacak Resi Lain</span>
            </a>
            
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-extrabold font-mono text-slate-900 tracking-tight">
                    {{ $shipment->tracking_number }}
                </h1>

                <!-- BADGE INDIKATOR SLA / DELAY ENGINE (SLIDE 08) -->
                @if ($shipment->current_status === 'CANCELLED')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300 flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                        <span>DIBATALKAN (CANCELLED)</span>
                    </span>
                @elseif ($shipment->delay_status === 'DELAYED')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300 flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                        <span>TERTUNDA (+{{ round($shipment->delay_duration_minutes / 60) }} JAM) &bull; SEVERITY: {{ $shipment->delay_severity }}</span>
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center space-x-1">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span>ON TIME (TEPAT WAKTU)</span>
                    </span>
                @endif
            </div>
        </div>

        <!-- INFO PERUSAHAAN PELAYARAN / CARRIER -->
        <div class="bg-white px-4 py-2.5 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center font-black text-xs uppercase shadow-sm">
                {{ substr($shipment->carrier->code, 0, 3) }}
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Jasa Pengiriman / Carrier</span>
                <p class="text-sm font-bold text-slate-900 leading-tight">{{ $shipment->carrier->name }}</p>
            </div>
        </div>
    </div>

    <!-- PANEL OPERATOR: KONTROL SIKLUS HIDUP STATE MACHINE (SLIDE 06 & 08) -->
    @auth
        @if(Auth::user()->isAdmin() || Auth::user()->isOperator())
            @php
                $allowedNextStatuses = App\Models\Shipment::STATUS_FLOW[$shipment->current_status] ?? [];
            @endphp
            <div class="mb-6 bg-slate-900 text-white p-4 rounded-2xl shadow-lg border border-slate-800 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-400/30 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sky-400">Panel Operator &bull; State Machine & Delay Control (Slide 06 & 08)</span>
                            <p class="text-xs text-slate-300">Status kargo saat ini: <strong class="text-white">{{ $shipment->current_status }}</strong> &bull; SLA: <strong class="{{ $shipment->delay_status === 'DELAYED' ? 'text-rose-400' : 'text-emerald-400' }}">{{ $shipment->delay_status }}</strong></p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Update Status State Machine -->
                        @if(!empty($allowedNextStatuses))
                            <form action="{{ route('shipments.status', $shipment->tracking_number, false) }}" method="POST" class="flex items-center space-x-2">
                                @csrf
                                <select name="status" required class="px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-xl text-xs text-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                    <option value="">-- Majukan Status Kargo --</option>
                                    @foreach($allowedNextStatuses as $nextStatus)
                                        <option value="{{ $nextStatus }}">Ubah ke {{ $nextStatus }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3.5 py-1.5 bg-sky-500 hover:bg-sky-600 text-slate-950 font-bold text-xs rounded-xl shadow-md transition cursor-pointer">
                                    Update
                                </button>
                            </form>
                        @else
                            <span class="px-2.5 py-1.5 rounded-xl text-xs font-bold {{ $shipment->current_status === 'CANCELLED' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' }}">
                                🔒 Status Terminal ({{ $shipment->current_status }})
                            </span>
                        @endif

                        <!-- Tombol Buka Modal Lapor Kendala / Delay -->
                        <button type="button" onclick="document.getElementById('exceptionModal').classList.toggle('hidden')" class="px-3 py-1.5 bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/40 font-bold text-xs rounded-xl transition flex items-center space-x-1 cursor-pointer">
                            <span>⚠️ Lapor Kendala / Delay (Slide 08)</span>
                        </button>
                    </div>
                </div>

                <!-- MODAL / FORM COLLAPSIBLE LAPOR KENDALA (SLIDE 08) -->
                <div id="exceptionModal" class="hidden mt-4 pt-4 border-t border-slate-800 bg-slate-950/60 p-4 rounded-xl border border-rose-500/30">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2 text-rose-400 text-xs font-bold uppercase tracking-wider">
                            <span>⚠️ Form Laporan Kendala Lapangan & Penundaan ETA</span>
                        </div>
                        <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')" class="text-slate-400 hover:text-white text-xs font-bold">
                            ✕ Tutup
                        </button>
                    </div>

                    <form action="{{ route('shipments.exceptions.store', $shipment->tracking_number, false) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        @csrf
                        <div>
                            <label class="block text-slate-400 mb-1 font-semibold">Jenis Kendala (Slide 08):</label>
                            <select name="exception_type" required class="w-full px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-white">
                                <option value="WEATHER_DELAY">WEATHER DELAY (Badai / Cuaca Ekstrem Laut)</option>
                                <option value="CUSTOMS_HOLD">CUSTOMS HOLD (Tertahan Bea Cukai / Karantina)</option>
                                <option value="PORT_CONGESTION">PORT CONGESTION (Kepadatan Antrian Dermaga)</option>
                                <option value="DAMAGED">DAMAGED (Kerusakan Teknis Kontainer)</option>
                                <option value="DOCUMENTATION_ISSUE">DOCUMENTATION ISSUE (Kendala Manifest Impor)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-400 mb-1 font-semibold">Tingkat Keparahan / Delay:</label>
                            <select name="severity" required class="w-full px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-white" onchange="document.getElementById('delayInput').value = this.value === 'LOW' ? 12 : (this.value === 'MEDIUM' ? 36 : 84)">
                                <option value="LOW">LOW (Delay 12 Jam)</option>
                                <option value="MEDIUM" selected>MEDIUM (Delay 36 Jam / Cuaca Buruk)</option>
                                <option value="HIGH">HIGH (Delay 84 Jam / Kritis)</option>
                            </select>
                            <input type="hidden" name="additional_delay_hours" id="delayInput" value="36">
                        </div>

                        <div>
                            <label class="block text-slate-400 mb-1 font-semibold">Deskripsi Kejadian Lapangan:</label>
                            <input type="text" name="description" required placeholder="Contoh: Terjadi gelombang tinggi di Selat Karimata..." class="w-full px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-lg text-white">
                        </div>

                        <div class="sm:col-span-3 pt-2 flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-md transition flex items-center space-x-1.5 cursor-pointer">
                                <span>Simpan Kendala & Picu Delay Otomatis</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endauth

    <!-- ========================================================================= -->
    <!-- 1. STEPPER PROGRES PENGIRIMAN (GAYA SHOPEE / E-COMMERCE STEPPER) -->
    <!-- ========================================================================= -->
    @if ($shipment->current_status === 'CANCELLED')
        <div class="mb-8 bg-gradient-to-r from-rose-500/10 via-rose-500/5 to-transparent border-l-4 border-rose-600 p-6 rounded-r-2xl bg-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center font-black text-xl shadow-inner flex-shrink-0">
                    ✕
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h2 class="text-base font-extrabold text-rose-900">Pengiriman Kargo Telah Dibatalkan</h2>
                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-200 text-rose-900 uppercase">Terminal State</span>
                    </div>
                    <p class="text-xs text-rose-700 mt-1">
                        {{ $latestEvent->description ?? 'Pengiriman kargo ini telah resmi dihentikan oleh operator terminal.' }}
                    </p>
                </div>
            </div>
            <div class="text-xs text-slate-500 sm:text-right font-mono">
                Waktu Pembatalan:<br>
                <strong class="text-slate-800">{{ $latestEvent ? \Carbon\Carbon::parse($latestEvent->event_time)->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}</strong>
            </div>
        </div>
    @else
    @php
        $statusLevels = [
            'CREATED'    => 1,
            'BOOKED'     => 2,
            'PICKED_UP'  => 3,
            'IN_TRANSIT' => 4,
            'DELIVERED'  => 5,
        ];
        $currentLevel = $statusLevels[$shipment->current_status] ?? 3;
    @endphp

    <div class="mb-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-6">Status Tahapan Pengiriman</h2>

        <div class="relative">
            <!-- Garis Penghubung Background -->
            <div class="absolute top-5 left-4 right-4 h-1 bg-slate-200 -z-0 hidden sm:block">
                <!-- Garis Hijau yang sudah aktif -->
                <div class="h-full bg-emerald-500 transition-all duration-500" style="width: {{ (($currentLevel - 1) / 4) * 100 }}%"></div>
            </div>

            <!-- 5 Langkah Stepper -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 relative z-10">
                
                <!-- Step 1: Dibuat -->
                <div class="text-center sm:text-left flex flex-col sm:items-center">
                    <div class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentLevel >= 1 ? 'bg-emerald-500 text-white ring-4 ring-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                        @if($currentLevel > 1) ✓ @else 1 @endif
                    </div>
                    <span class="text-xs font-bold text-slate-900 mt-2 block text-center">Pesanan Dibuat</span>
                    <span class="text-[10px] text-slate-400 block text-center">Resi Diterbitkan</span>
                </div>

                <!-- Step 2: Dikonfirmasi -->
                <div class="text-center sm:text-left flex flex-col sm:items-center">
                    <div class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentLevel >= 2 ? 'bg-emerald-500 text-white ring-4 ring-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                        @if($currentLevel > 2) ✓ @else 2 @endif
                    </div>
                    <span class="text-xs font-bold text-slate-900 mt-2 block text-center">Booking Kapal</span>
                    <span class="text-[10px] text-slate-400 block text-center">Kontainer Disiapkan</span>
                </div>

                <!-- Step 3: Dimuat di Pelabuhan -->
                <div class="text-center sm:text-left flex flex-col sm:items-center">
                    <div class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentLevel >= 3 ? 'bg-emerald-500 text-white ring-4 ring-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                        @if($currentLevel > 3) ✓ @else 3 @endif
                    </div>
                    <span class="text-xs font-bold text-slate-900 mt-2 block text-center">Dimuat di Asal</span>
                    <span class="text-[10px] text-slate-400 block text-center">{{ $shipment->origin->code }}</span>
                </div>

                <!-- Step 4: Dalam Pelayaran Laut -->
                <div class="text-center sm:text-left flex flex-col sm:items-center">
                    <div class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentLevel >= 4 ? ($currentLevel === 4 ? 'bg-sky-500 text-white ring-4 ring-sky-200 animate-pulse' : 'bg-emerald-500 text-white ring-4 ring-emerald-100') : 'bg-slate-100 text-slate-400' }}">
                        @if($currentLevel > 4) ✓ @elseif($currentLevel === 4) 🚢 @else 4 @endif
                    </div>
                    <span class="text-xs font-bold {{ $currentLevel === 4 ? 'text-sky-600' : 'text-slate-900' }} mt-2 block text-center">Dalam Pelayaran</span>
                    <span class="text-[10px] text-slate-400 block text-center">Transit di Laut</span>
                </div>

                <!-- Step 5: Tiba di Tujuan -->
                <div class="text-center sm:text-left flex flex-col sm:items-center col-span-2 sm:col-span-1">
                    <div class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentLevel >= 5 ? 'bg-emerald-500 text-white ring-4 ring-emerald-200' : 'bg-slate-100 text-slate-400' }}">
                        @if($currentLevel >= 5) ✓ @else 5 @endif
                    </div>
                    <span class="text-xs font-bold {{ $currentLevel >= 5 ? 'text-emerald-600' : 'text-slate-900' }} mt-2 block text-center">Tiba di Tujuan</span>
                    <span class="text-[10px] text-slate-400 block text-center">{{ $shipment->destination->code }}</span>
                </div>

            </div>
        </div>
    </div>
    @endif

    <!-- BANNER PERINGATAN GANGGUAN / EXCEPTIONS JIKA ADA -->
    @if ($shipment->exceptions->where('status', '!=', 'RESOLVED')->count() > 0)
        @foreach ($shipment->exceptions->where('status', '!=', 'RESOLVED') as $exc)
            <div class="mb-6 bg-gradient-to-r from-rose-500/10 via-amber-500/10 to-transparent border-l-4 border-rose-500 p-4 rounded-r-2xl bg-white shadow-sm">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-center space-x-2">
                            <h3 class="text-sm font-bold text-rose-900 uppercase tracking-wide">
                                Anomali Operasional Terdeteksi: {{ str_replace('_', ' ', $exc->exception_type) }}
                            </h3>
                            <span class="text-[10px] font-extrabold px-2 py-0.5 rounded bg-rose-200 text-rose-900">
                                Severity: {{ $exc->severity }}
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 mt-1 leading-relaxed">{{ $exc->description }}</p>
                        <div class="flex flex-wrap items-center justify-between gap-2 mt-2 pt-2 border-t border-rose-100">
                            <p class="text-[11px] text-slate-500">
                                Terdeteksi pada: {{ \Carbon\Carbon::parse($exc->detected_at)->translatedFormat('d M Y, H:i') }} WIB &bull; Status: <strong class="text-amber-700 uppercase">{{ $exc->status }}</strong>
                            </p>
                            @auth
                                @if(Auth::user()->isAdmin() || Auth::user()->isOperator())
                                    <form action="{{ route('shipments.exceptions.resolve', $exc->id, false) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="resolution_notes" value="Kendala telah diatasi oleh petugas terminal. Kapal melanjutkan pelayaran normal.">
                                        <button type="submit" onclick="return confirm('Tandai kendala ini sudah selesai ditangani (RESOLVED)?')" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] rounded-lg shadow-sm transition flex items-center space-x-1 cursor-pointer">
                                            <span>✓ Selesaikan Kendala (Resolve)</span>
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    <!-- GRID UTAMA (KIRI: PETA & MANIFEST | KANAN: STATUS TERKINI & RIWAYAT KRONOLOGIS GAYA SHOPEE) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- ========================================================================= -->
        <!-- KOLOM KIRI (7/12): PETA PELAYARAN & DETAIL PETI KEMAS -->
        <!-- ========================================================================= -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- KARTU PETA INTERAKTIF LEAFLET (BERSIH & ELEGAN) -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-sky-500 animate-pulse"></span>
                        <h2 class="text-base font-bold text-slate-900">Peta Posisi Rute Pelayaran</h2>
                    </div>
                    <span class="text-xs text-slate-400 font-mono">OpenStreetMap &bull; Leaflet.js</span>
                </div>

                <!-- WADAH PETA LEAFLET -->
                <div id="shipmentMap" class="w-full h-[380px] rounded-xl border border-slate-200 shadow-inner z-10"></div>

                <!-- KETERANGAN LEGENDA PETA -->
                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 border border-white shadow-sm inline-block"></span>
                        <span>Asal: <strong>{{ $shipment->origin->name }} ({{ $shipment->origin->code }})</strong></span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-sky-500 border border-white shadow-sm inline-block"></span>
                        <span>Pos Checkpoint Di Laut</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded-full bg-rose-500 border border-white shadow-sm inline-block"></span>
                        <span>Tujuan: <strong>{{ $shipment->destination->name }} ({{ $shipment->destination->code }})</strong></span>
                    </div>
                </div>
            </div>

            <!-- RINCIAN MUATAN & MANIFEST KONTAINER -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-base font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">
                    Manifest Peti Kemas & Komoditas Kargo
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase">Tipe Kontainer</span>
                        <p class="text-sm font-bold text-slate-800">{{ $shipment->cargo_type }}</p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase">Total Berat</span>
                        <p class="text-sm font-bold text-slate-800">{{ number_format($shipment->total_weight_kg, 2) }} kg</p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase">Volume Ruang</span>
                        <p class="text-sm font-bold text-slate-800">{{ $shipment->total_volume_cbm ?? '-' }} CBM</p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase">Nilai Pabean</span>
                        <p class="text-sm font-bold text-slate-800">{{ $shipment->currency }} {{ number_format($shipment->declared_value, 2) }}</p>
                    </div>
                </div>

                <!-- TABEL BARANG / ITEMS -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-slate-400 uppercase font-semibold border-b border-slate-200">
                                <th class="pb-2">Nama Komoditas</th>
                                <th class="pb-2">HS Code</th>
                                <th class="pb-2">Jumlah</th>
                                <th class="pb-2">Berat</th>
                                <th class="pb-2 text-right">Status Bahaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach ($shipment->items as $item)
                                <tr>
                                    <td class="py-3 font-semibold text-slate-900">{{ $item->item_name }}</td>
                                    <td class="py-3 font-mono font-medium text-sky-700">{{ $item->hs_code ?? '-' }}</td>
                                    <td class="py-3">{{ $item->quantity }} {{ $item->package_type }}</td>
                                    <td class="py-3">{{ number_format($item->weight_kg, 2) }} kg</td>
                                    <td class="py-3 text-right">
                                        @if ($item->is_dangerous_goods)
                                            <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold">HAZMAT / DG</span>
                                        @else
                                            <span class="text-slate-400 font-medium">Non-Hazmat</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- KOLOM KANAN (5/12): STATUS TERKINI & RIWAYAT PERJALANAN GAYA SHOPEE -->
        <!-- ========================================================================= -->
        <div class="lg:col-span-5 space-y-6">

            @php
                $latestEvent = $shipment->trackingEvents->sortByDesc('event_time')->first();
            @endphp

            <!-- KOTAK STATUS TERKINI (SHOPEE STYLE HIGHLIGHT CARD) -->
            @if($shipment->current_status === 'CANCELLED')
                <div class="bg-gradient-to-br from-rose-700 via-rose-800 to-slate-900 text-white p-5 rounded-2xl shadow-md border border-rose-500/30">
                    <div class="flex items-center space-x-2 text-rose-200 text-xs font-bold uppercase tracking-wider mb-2">
                        <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                        <span>Status Terkini Kargo</span>
                    </div>

                    <h3 class="text-lg font-black tracking-tight leading-snug text-white">
                        Pengiriman Kargo Telah Dibatalkan (Cancelled)
                    </h3>

                    <p class="text-xs text-rose-100 mt-1 leading-relaxed">
                        @if($latestEvent)
                            {{ $latestEvent->description }}
                        @else
                            Pengiriman muatan kontainer ini telah resmi dibatalkan dan proses logistik dihentikan.
                        @endif
                    </p>

                    <div class="mt-4 pt-3 border-t border-rose-600/40 flex items-center justify-between text-xs">
                        <div>
                            <span class="text-[10px] text-rose-200 uppercase font-semibold">Status Operasional:</span>
                            <p class="font-bold text-white text-sm">
                                Dibatalkan (Terminal State)
                            </p>
                        </div>
                        @if($latestEvent)
                            <div class="text-right">
                                <span class="text-[10px] text-rose-200 uppercase font-semibold">Waktu Pembatalan:</span>
                                <p class="font-bold text-white text-xs">
                                    {{ \Carbon\Carbon::parse($latestEvent->event_time)->diffForHumans() }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-gradient-to-br from-emerald-600 to-teal-700 text-white p-5 rounded-2xl shadow-md">
                    <div class="flex items-center space-x-2 text-emerald-100 text-xs font-bold uppercase tracking-wider mb-2">
                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        <span>Status Terkini Paket Kargo</span>
                    </div>

                    <h3 class="text-lg font-black tracking-tight leading-snug">
                        @if($shipment->current_status === 'DELIVERED')
                            Paket Kargo Telah Berhasil Diterima di Tujuan
                        @elseif($shipment->current_status === 'IN_TRANSIT')
                            Kargo Sedang Dalam Perjalanan Laut
                        @elseif($shipment->current_status === 'PICKED_UP')
                            Kargo Telah Dimuat di Pelabuhan Asal
                        @elseif($shipment->current_status === 'BOOKED')
                            Pemesanan Ruang Kapal Telah Dikonfirmasi
                        @else
                            Pesanan Pengiriman Telah Dibuat
                        @endif
                    </h3>

                    <p class="text-xs text-emerald-100 mt-1 leading-relaxed">
                        @if($latestEvent)
                            {{ $latestEvent->description }}
                        @else
                            Kargo sedang dalam proses penanganan oleh pihak armada pelayaran {{ $shipment->carrier->name }}.
                        @endif
                    </p>

                    <div class="mt-4 pt-3 border-t border-emerald-500/40 flex items-center justify-between text-xs">
                        <div>
                            <span class="text-[10px] text-emerald-200 uppercase font-semibold">Estimasi Tiba (ETA):</span>
                            <p class="font-bold text-white text-sm">
                                {{ \Carbon\Carbon::parse($shipment->estimated_arrival)->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                        </div>
                        @if($latestEvent)
                            <div class="text-right">
                                <span class="text-[10px] text-emerald-200 uppercase font-semibold">Update Terakhir:</span>
                                <p class="font-bold text-white text-xs">
                                    {{ \Carbon\Carbon::parse($latestEvent->event_time)->diffForHumans() }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- WIDGET CUACA SATELIT REAL-TIME (OPEN-METEO LIVE TELEMETRY) - SLIDE 09 -->
            @if ($currentWeather)
                <div id="liveWeatherWidget" class="bg-gradient-to-br from-slate-900 via-slate-900 to-sky-950 text-white p-5 rounded-2xl border border-sky-900/40 shadow-lg relative overflow-hidden">
                    
                    <!-- Glow Efek Maritim di Pojok -->
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-sky-500/10 rounded-full blur-2xl pointer-events-none"></div>

                    <!-- Header Widget -->
                    <div class="flex items-center justify-between mb-3 border-b border-slate-800/80 pb-2.5">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-sky-400">
                                Cuaca Satelit Maritim Real-Time (Open-Meteo)
                            </span>
                        </div>
                        <button type="button" onclick="refreshLiveWeather()" id="btnRefreshWeather" class="text-[11px] font-bold text-sky-400 hover:text-white flex items-center space-x-1 transition cursor-pointer" title="Perbarui data cuaca real-time dari satelit">
                            <svg id="refreshIcon" class="w-3.5 h-3.5 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span id="refreshLabel">Segarkan</span>
                        </button>
                    </div>

                    <!-- Isi Cuaca Utama -->
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="flex items-baseline space-x-2">
                                <span id="weatherTemp" class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                                    {{ round($currentWeather['temperature_c'], 1) }}°C
                                </span>
                                @if(isset($currentWeather['feels_like_c']))
                                    <span id="weatherFeelsLike" class="text-xs text-slate-400 font-medium">
                                        (Terasa {{ round($currentWeather['feels_like_c'], 1) }}°C)
                                    </span>
                                @endif
                            </div>

                            <p id="weatherCond" class="text-sm font-bold text-sky-300 mt-1 flex items-center gap-1.5">
                                <span>{{ $currentWeather['condition'] ?? 'Cerah Berawan' }}</span>
                            </p>
                        </div>

                        <!-- Ikon Cuaca Dinamis -->
                        <div id="weatherIcon" class="text-4xl sm:text-5xl filter drop-shadow select-none">
                            {{ $currentWeather['icon'] ?? '⛅' }}
                        </div>
                    </div>

                    <!-- Baris Info Tambahan: Angin & Kelembaban -->
                    <div class="mt-4 pt-3 border-t border-slate-800/80 grid grid-cols-2 gap-2 text-xs text-slate-300">
                        <div class="flex items-center space-x-1.5">
                            <span class="text-sky-400">💨</span>
                            <span>Angin: <strong id="weatherWind" class="text-white">{{ round($currentWeather['wind_speed'], 1) }} km/h</strong></span>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <span class="text-sky-400">💧</span>
                            <span>Kelembaban: <strong id="weatherHumidity" class="text-white">{{ $currentWeather['humidity'] ?? 75 }}%</strong></span>
                        </div>
                    </div>

                    <!-- Footer Lokasi & Waktu Observasi -->
                    <div class="mt-3 text-[10px] text-slate-400 flex flex-wrap items-center justify-between gap-2">
                        <span class="truncate">
                            📍 Pantauan: <strong id="weatherLoc" class="text-slate-300">{{ $currentWeather['location_name'] ?? 'Posisi Kapal' }}</strong>
                        </span>
                        <span id="weatherObserved" class="text-sky-400 font-mono">
                            {{ $currentWeather['observed_at'] ?? 'Live Satelit' }}
                        </span>
                    </div>

                </div>
            @endif

            <!-- RIWAYAT DETAIL PERJALANAN (TIMELINE KRONOLOGIS SHOPEE STYLE - TERBARU DI ATAS) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                        Riwayat Perjalanan Paket
                    </h3>
                    <span class="text-[11px] text-slate-400">Waktu Indonesia Barat (WIB)</span>
                </div>

                <!-- Vertical Timeline Stepper (Reverse Chronological: Terbaru Paling Atas) -->
                <div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    
                    @php
                        // Urutkan event dari yang terbaru ke terlama persis seperti Shopee
                        $sortedEvents = $shipment->trackingEvents->sortByDesc('event_time')->values();
                    @endphp

                    @forelse ($sortedEvents as $index => $event)
                        @php
                            $isLatest = $loop->first;
                            $isException = ($event->event_type === 'EXCEPTION');
                        @endphp
                        <div class="relative group">
                            <!-- Bullet Icon (Merah jika kendala, Hijau berdenyut jika posisi terbaru, Abu jika riwayat lampau) -->
                            @if($isException)
                                <div class="absolute -left-[27px] top-1 w-4 h-4 rounded-full bg-rose-500 border-2 border-white ring-4 ring-rose-100 flex items-center justify-center text-[9px] text-white font-black leading-none">!</div>
                            @elseif($isLatest)
                                <div class="absolute -left-[27px] top-1 w-4 h-4 rounded-full bg-emerald-500 border-2 border-white ring-4 ring-emerald-100 animate-pulse"></div>
                            @else
                                <div class="absolute -left-[26px] top-1.5 w-3 h-3 rounded-full bg-slate-300 border-2 border-white"></div>
                            @endif

                            <div class="text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold {{ $isException ? 'text-rose-700 text-sm' : ($isLatest ? 'text-emerald-700 text-sm' : 'text-slate-800') }}">
                                        {{ $event->location_name }}
                                    </span>
                                    <span class="text-[11px] font-mono {{ $isException ? 'text-rose-600 font-bold' : ($isLatest ? 'text-emerald-600 font-bold' : 'text-slate-400') }}">
                                        {{ \Carbon\Carbon::parse($event->event_time)->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </div>

                                <div class="flex items-center space-x-2 mt-1">
                                    @if($isException)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                            ⚠️ KENDALA LAPANGAN
                                        </span>
                                    @elseif($isLatest)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                            POSISI TERKINI
                                        </span>
                                    @endif
                                    <span class="font-semibold {{ $isException ? 'text-rose-600' : 'text-sky-700' }} uppercase text-[10px] tracking-wider">{{ $event->event_type }}</span>
                                    @if ($event->weather_condition)
                                        <span class="text-[10px] text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded">
                                            ⛅ {{ $event->weather_condition }} ({{ $event->weather_temp_c }}°C)
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1.5 leading-relaxed {{ $isException ? 'text-rose-900 bg-rose-50/80 p-2 rounded-lg border border-rose-200 font-medium' : ($isLatest ? 'text-slate-800 font-medium' : 'text-slate-500') }}">
                                    {{ $event->description }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 py-4 text-center">
                            Belum ada riwayat perjalanan yang tercatat untuk kargo ini.
                        </div>
                    @endforelse

                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // KUMPULKAN TITIK KOORDINAT PELABUHAN & CHECKPOINTS
    const waypoints = [
        @if($shipment->origin && $shipment->origin->latitude && $shipment->origin->longitude)
        {
            lat: {{ $shipment->origin->latitude }},
            lng: {{ $shipment->origin->longitude }},
            title: "Pelabuhan Asal: {{ addslashes($shipment->origin->name) }}",
            type: "origin",
            name: "{{ addslashes($shipment->origin->name) }}",
            time: "Pelabuhan Asal"
        },
        @endif

        @foreach($shipment->trackingEvents->sortBy('event_time') as $idx => $event)
            @if($event->latitude && $event->longitude)
            {
                lat: {{ $event->latitude }},
                lng: {{ $event->longitude }},
                title: "{{ addslashes($event->location_name) }}",
                type: "event",
                name: "{{ addslashes($event->location_name) }}",
                time: "{{ \Carbon\Carbon::parse($event->event_time)->translatedFormat('d M Y, H:i') }} WIB",
                desc: "{{ addslashes($event->description) }}",
                weather: "{{ $event->weather_condition ? addslashes($event->weather_condition . ' (' . $event->weather_temp_c . '°C)') : '' }}"
            },
            @endif
        @endforeach

        @if($shipment->destination && $shipment->destination->latitude && $shipment->destination->longitude)
        {
            lat: {{ $shipment->destination->latitude }},
            lng: {{ $shipment->destination->longitude }},
            title: "Pelabuhan Tujuan: {{ addslashes($shipment->destination->name) }}",
            type: "destination",
            name: "{{ addslashes($shipment->destination->name) }}",
            time: "Pelabuhan Tujuan"
        }
        @endif
    ];

    if (waypoints.length > 0) {
        // INISIALISASI PETA LEAFLET
        const map = L.map('shipmentMap').setView([waypoints[0].lat, waypoints[0].lng], 5);

        // TILE OPENSTREETMAP (GRATIS, NO API KEY)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const latLngs = [];

        // PASANG PIN PADA SETIAP TITIK WAYPOINT
        waypoints.forEach((wp, index) => {
            latLngs.push([wp.lat, wp.lng]);

            let iconColor = '#0284c7';
            let label = (index + 1).toString();

            if (wp.type === 'origin') {
                iconColor = '#10b981'; // Hijau untuk Asal
                label = 'A';
            } else if (wp.type === 'destination') {
                iconColor = '#ef4444'; // Merah untuk Tujuan
                label = 'B';
            }

            const customMarker = L.divIcon({
                className: 'custom-map-pin',
                html: `<div style="background-color: ${iconColor}; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">${label}</div>`,
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });

            let popupContent = `
                <div style="font-family: inherit; min-width: 160px;">
                    <strong style="color: #0f172a; font-size: 13px;">${wp.title}</strong>
                    <div style="color: #64748b; font-size: 11px; margin-top: 2px;">${wp.time}</div>
            `;

            if (wp.desc) {
                popupContent += `<p style="color: #334155; font-size: 11px; margin-top: 6px; line-height: 1.4;">${wp.desc}</p>`;
            }

            if (wp.weather) {
                popupContent += `<div style="color: #0284c7; font-size: 11px; font-weight: bold; margin-top: 4px;">⛅ ${wp.weather}</div>`;
            }

            popupContent += `</div>`;

            L.marker([wp.lat, wp.lng], { icon: customMarker })
                .addTo(map)
                .bindPopup(popupContent);
        });

        // GAMBAR GARIS RUTE PELAYARAN (POLYLINE)
        const currentStatus = '{{ $shipment->current_status }}';
        const isCancelled = currentStatus === 'CANCELLED';
        const polyline = L.polyline(latLngs, {
            color: isCancelled ? '#94a3b8' : '#0284c7',
            weight: isCancelled ? 3 : 4,
            opacity: isCancelled ? 0.5 : 0.85,
            dashArray: '6, 8',
            lineJoin: 'round'
        }).addTo(map);

        map.fitBounds(polyline.getBounds(), { padding: [50, 50] });

        // TANDAI POSISI TERKINI DENGAN PIN ELEGAN SECARA DINAMIS
        let shipLat = waypoints[0].lat;
        let shipLng = waypoints[0].lng;
        let shipLocationName = waypoints[0].name;
        let shipTime = waypoints[0].time;

        if (currentStatus === 'CANCELLED') {
            // Posisi dibatalkan (di pelabuhan asal atau posisi terakhir saat dibatalkan)
            if (waypoints.length > 2) {
                const latestWp = waypoints[waypoints.length - 2];
                shipLat = latestWp.lat;
                shipLng = latestWp.lng;
                shipLocationName = latestWp.name + ' (Dibatalkan di Titik Ini)';
                shipTime = latestWp.time;
            } else {
                shipLat = waypoints[0].lat;
                shipLng = waypoints[0].lng;
                shipLocationName = waypoints[0].name + ' (Dibatalkan Sebelum Berlayar)';
                shipTime = waypoints[0].time;
            }
        } else if (currentStatus === 'DELIVERED') {
            // Jika sudah DELIVERED, posisikan kapal bersandar di Pelabuhan Tujuan (Titik B)
            const destWp = waypoints[waypoints.length - 1];
            shipLat = destWp.lat;
            shipLng = destWp.lng;
            shipLocationName = destWp.name + ' (Bersandar di Pelabuhan Tujuan)';
            shipTime = 'Paket Berhasil Diterima';
        } else if (currentStatus === 'IN_TRANSIT') {
            // Jika IN_TRANSIT, posisikan di checkpoint transit terbaru atau tengah laut
            if (waypoints.length > 2) {
                const latestWp = waypoints[waypoints.length - 2];
                shipLat = latestWp.lat;
                shipLng = latestWp.lng;
                shipLocationName = latestWp.name + ' (Dalam Pelayaran Laut)';
                shipTime = latestWp.time;
            } else {
                shipLat = (waypoints[0].lat + waypoints[1].lat) / 2;
                shipLng = (waypoints[0].lng + waypoints[1].lng) / 2;
                shipLocationName = 'Perairan Laut Lepas (Dalam Pelayaran)';
                shipTime = 'Sedang Berlayar';
            }
        } else {
            // Masih di Pelabuhan Asal (CREATED, BOOKED, PICKED_UP)
            shipLat = waypoints[0].lat;
            shipLng = waypoints[0].lng;
            shipLocationName = waypoints[0].name + ' (Dermaga Keberangkatan)';
            shipTime = 'Persiapan Muat Kontainer';
        }

        let pinBg = '#0284c7';
        let pinPing = 'rgba(2, 132, 199, 0.4)';
        let pinIcon = '🚢';

        if (currentStatus === 'CANCELLED') {
            pinBg = '#e11d48';
            pinPing = 'rgba(225, 29, 72, 0.3)';
            pinIcon = '✕';
        } else if (currentStatus === 'DELIVERED') {
            pinBg = '#10b981';
            pinPing = 'rgba(16, 185, 129, 0.4)';
            pinIcon = '🚢';
        }

        const shipIcon = L.divIcon({
            className: 'vessel-current-pin',
            html: `
                <div style="position: relative; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 42px; height: 42px; border-radius: 50%; background: ${pinPing}; ${currentStatus === 'CANCELLED' ? '' : 'animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;'}"></div>
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: ${pinBg}; border: 2px solid #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; font-size: ${currentStatus === 'CANCELLED' ? '15px' : '16px'}; color: #ffffff; font-weight: bold;">
                        ${pinIcon}
                    </div>
                </div>
            `,
            iconSize: [42, 42],
            iconAnchor: [21, 21]
        });

        L.marker([shipLat, shipLng], { icon: shipIcon, zIndexOffset: 1000 })
            .addTo(map)
            .bindPopup(`
                <div style="font-family: inherit; font-size: 12px; min-width: 180px;">
                    <strong style="color: ${currentStatus === 'CANCELLED' ? '#e11d48' : (currentStatus === 'DELIVERED' ? '#10b981' : '#0284c7')}; font-size: 13px;">
                        ${currentStatus === 'CANCELLED' ? '✕ PENGIRIMAN DIBATALKAN' : '● POSISI TERKINI KAPAL'}
                    </strong>
                    <div style="color: #0f172a; font-weight: bold; margin-top: 3px;">${shipLocationName}</div>
                    <div style="color: #64748b; font-size: 11px; margin-top: 2px;">Waktu: ${shipTime}</div>
                    <div style="color: ${currentStatus === 'CANCELLED' ? '#e11d48' : '#0284c7'}; font-size: 11px; font-weight: bold; margin-top: 3px;">Status: ${currentStatus}</div>
                    @if($currentWeather)
                        <div style="background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px; padding: 4px 8px; margin-top: 6px; font-size: 11px; color: #0369a1;">
                            <span>{{ $currentWeather['icon'] ?? '⛅' }} Cuaca: <strong>{{ round($currentWeather['temperature_c'], 1) }}°C &bull; {{ $currentWeather['condition'] ?? 'Cerah' }}</strong></span>
                        </div>
                    @endif
                </div>
            `);
    }
});

// FUNGSI FETCH API LIVE WEATHER TANPA RELOAD (SLIDE 09 & 14)
function refreshLiveWeather() {
    const icon = document.getElementById('refreshIcon');
    const label = document.getElementById('refreshLabel');

    if (icon) icon.classList.add('animate-spin');
    if (label) label.textContent = 'Memuat...';

    fetch('{{ route("tracking.weather", $shipment->tracking_number) }}')
        .then(response => response.json())
        .then(res => {
            if (res.success && res.data) {
                const d = res.data;
                const tempEl = document.getElementById('weatherTemp');
                const condEl = document.getElementById('weatherCond');
                const iconEl = document.getElementById('weatherIcon');
                const windEl = document.getElementById('weatherWind');
                const humEl = document.getElementById('weatherHumidity');
                const locEl = document.getElementById('weatherLoc');
                const obsEl = document.getElementById('weatherObserved');
                const feelsEl = document.getElementById('weatherFeelsLike');

                if (tempEl) tempEl.textContent = Math.round(d.temperature_c * 10) / 10 + '°C';
                if (feelsEl && d.feels_like_c) feelsEl.textContent = '(Terasa ' + Math.round(d.feels_like_c * 10) / 10 + '°C)';
                if (condEl) condEl.innerHTML = '<span>' + d.condition + '</span>';
                if (iconEl) iconEl.textContent = d.icon || '⛅';
                if (windEl) windEl.textContent = Math.round(d.wind_speed * 10) / 10 + ' km/h';
                if (humEl) humEl.textContent = (d.humidity || 75) + '%';
                if (locEl) locEl.textContent = d.location_name;
                if (obsEl) obsEl.textContent = d.observed_at + ' (Baru diperbarui)';
            }
        })
        .catch(err => {
            console.error('Gagal mengambil data cuaca live:', err);
        })
        .finally(() => {
            setTimeout(() => {
                if (icon) icon.classList.remove('animate-spin');
                if (label) label.textContent = 'Segarkan';
            }, 600);
        });
}
</script>
@endpush
