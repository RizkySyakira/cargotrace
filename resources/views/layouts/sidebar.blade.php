@php
    $currentUser = Auth::user();
    $currentActive = $active ?? 'dashboard';
    $unresolvedExceptions = \App\Models\ShipmentException::where('status', '!=', 'RESOLVED')->count();
@endphp

<aside class="w-64 bg-slate-950 text-slate-300 flex-shrink-0 hidden md:flex flex-col justify-between border-r border-slate-800/80 select-none shadow-2xl">
    <div>
        <!-- Logo CargoTrace & Brand Header -->
        <div class="h-16 flex items-center space-x-3 px-5 border-b border-slate-800/80 bg-slate-950">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-sky-500 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-sky-500/25 ring-1 ring-white/20 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                </svg>
            </div>
            <div class="overflow-hidden">
                <div class="flex items-center space-x-1.5">
                    <span class="font-extrabold text-base text-white tracking-tight">CargoTrace</span>
                    <span class="px-1.5 py-0.2 bg-sky-500/20 text-sky-400 text-[9px] font-mono font-bold rounded">2.0</span>
                </div>
                <p class="text-[9px] font-mono uppercase tracking-widest text-slate-400 font-semibold">Global Visibility</p>
            </div>
        </div>

        <!-- Navigasi Menu Sidebar Terstruktur & Elegan -->
        <nav class="p-3.5 space-y-4 text-[13px]">
            
            @if ($currentUser && $currentUser->isCustomer())
                <!-- ========================================================================= -->
                <!-- MENU KHUSUS CUSTOMER (CLEAN & CLIENT-FOCUSED - SLIDE 13) -->
                <!-- ========================================================================= -->
                @php
                    $customerShipmentCount = \App\Models\Shipment::where('customer_id', $currentUser->id)->count();
                @endphp
                <div>
                    <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 font-mono">
                        Menu Layanan Klien
                    </p>
                    <div class="space-y-1">
                        <!-- Kargo Saya -->
                        <a href="{{ route('dashboard') }}" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'dashboard' || $currentActive === 'shipments' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'dashboard' || $currentActive === 'shipments')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'dashboard' || $currentActive === 'shipments' ? 'text-sky-400' : 'text-slate-400 group-hover:text-slate-200' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span class="flex-grow">Kargo Saya</span>
                            <span class="text-[10px] bg-sky-500/20 text-sky-300 border border-sky-500/30 font-bold px-1.5 py-0.2 rounded-md font-mono">{{ $customerShipmentCount }}</span>
                        </a>

                        <!-- Lacak Nomor Resi -->
                        <a href="{{ url('/') }}" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'tracking' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'tracking')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'tracking' ? 'text-sky-400' : 'text-slate-400 group-hover:text-slate-200' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span class="flex-grow">Lacak Nomor Resi</span>
                            <span class="text-[10px] text-slate-500 font-normal">Cari</span>
                        </a>

                        <!-- Unduh Rekap CSV -->
                        <a href="{{ route('dashboard.export') }}" class="group flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-slate-300 hover:text-emerald-400 hover:bg-slate-800/60 font-medium transition-all duration-150">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="flex-grow">Unduh Rekap CSV</span>
                            <span class="text-[9px] font-mono px-1.5 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Excel</span>
                        </a>
                    </div>
                </div>

                <!-- KARTU INFORMASI PERUSAHAAN CUSTOMER -->
                <div class="p-3 bg-slate-900/90 rounded-2xl border border-slate-800/80 space-y-1.5">
                    <div class="flex items-center space-x-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 font-mono">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                        <span>Akun Customer:</span>
                    </div>
                    <p class="text-xs font-bold text-white truncate">{{ $currentUser->name }}</p>
                    <p class="text-[10px] text-slate-400 truncate font-mono">{{ $currentUser->email }}</p>
                    <div class="pt-1">
                        <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span>✓</span>
                            <span>Verified Shipper</span>
                        </span>
                    </div>
                </div>

            @else
                <!-- ========================================================================= -->
                <!-- MENU ADMIN & OPERATOR (COMMAND CENTER - SLIDE 05, 10, & 12) -->
                <!-- ========================================================================= -->
                <!-- GROUP 1: NAVIGASI UTAMA -->
                <div>
                    <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 font-mono">
                        Navigasi Utama
                    </p>
                    <div class="space-y-1">
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'dashboard' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'dashboard')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'dashboard' ? 'text-sky-400' : 'text-slate-400 group-hover:text-slate-200' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                            </svg>
                            <span class="flex-grow">Dashboard</span>
                        </a>

                        <!-- Shipments / Daftar Kargo -->
                        <a href="{{ route('dashboard') }}#recent-shipments" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'shipments' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'shipments')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'shipments' ? 'text-sky-400' : 'text-slate-400 group-hover:text-slate-200' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span class="flex-grow">Shipments</span>
                            <span class="text-[10px] text-slate-500 font-normal">Kargo</span>
                        </a>

                        <!-- Live Tracking / Pelacakan Publik -->
                        <a href="{{ url('/') }}" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'tracking' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'tracking')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'tracking' ? 'text-sky-400' : 'text-slate-400 group-hover:text-slate-200' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="flex-grow">Live Tracking</span>
                            <span class="text-[10px] text-slate-500 font-normal">Peta</span>
                        </a>
                    </div>
                </div>

                <!-- GROUP 2: OPERASIONAL & ARMADA -->
                <div>
                    <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 font-mono">
                        Operasional & Logistik
                    </p>
                    <div class="space-y-1">
                        <!-- Exceptions / Kendala & Delay -->
                        <a href="{{ route('dashboard', ['delay_status' => 'DELAYED']) }}" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'exceptions' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'exceptions')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'exceptions' ? 'text-sky-400' : 'text-slate-400 group-hover:text-amber-400' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span class="flex-grow">Exceptions</span>
                            @if ($unresolvedExceptions > 0)
                                <span class="px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-300 text-[10px] font-bold border border-rose-500/30">
                                    {{ $unresolvedExceptions }}
                                </span>
                            @endif
                        </a>

                        <!-- Carriers / Armada Pelayaran -->
                        <a href="{{ route('carriers.index') }}" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'carriers' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'carriers')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'carriers' ? 'text-sky-400' : 'text-slate-400 group-hover:text-slate-200' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="flex-grow">Carriers</span>
                            <span class="text-[10px] text-slate-500 font-normal">Armada</span>
                        </a>

                        <!-- Pelabuhan & Hub / Ports (Slide 05 & 12) -->
                        <a href="{{ route('locations.index') }}" class="group relative flex items-center space-x-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $currentActive === 'locations' ? 'bg-sky-500/10 text-sky-400 font-semibold border border-sky-500/20 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium' }}">
                            @if($currentActive === 'locations')
                                <span class="absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-5 bg-sky-400 rounded-r-full shadow-[0_0_8px_rgba(56,189,248,0.8)]"></span>
                            @endif
                            <svg class="w-4 h-4 {{ $currentActive === 'locations' ? 'text-sky-400' : 'text-slate-400 group-hover:text-slate-200' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="flex-grow">Pelabuhan & Hub</span>
                            <span class="text-[10px] text-slate-500 font-normal">Ports</span>
                        </a>
                    </div>
                </div>

                <!-- GROUP 3: INTEGRASI & DEVELOPER -->
                <div>
                    <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 font-mono">
                        Integrasi Developer
                    </p>
                    <div class="space-y-1">
                        <!-- REST API Docs -->
                        <a href="{{ url('/api/v1/public/track/CRG-2026-0001') }}" target="_blank" class="group flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/60 font-medium transition-all duration-150">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-sky-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                            <span class="flex-grow">REST API Docs</span>
                            <span class="text-[9px] font-mono px-1.5 py-0.5 rounded bg-slate-800 text-sky-400 border border-slate-700/60">JSON</span>
                        </a>
                    </div>
                </div>
            @endif

        </nav>

        </nav>
    </div>

    <!-- Footer Sidebar: User Profile & Quick Logout -->
    <div class="p-3 border-t border-slate-800/80 bg-slate-950/60">
        <div class="flex items-center justify-between p-2.5 bg-slate-900/90 rounded-xl border border-slate-800">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="relative flex-shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-sky-500 to-indigo-600 text-white flex items-center justify-center font-bold text-xs uppercase shadow-sm">
                        {{ substr($currentUser->name ?? 'User', 0, 2) }}
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 border-2 border-slate-900"></span>
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-bold text-white truncate leading-tight">{{ $currentUser->name ?? 'User' }}</p>
                    <p class="text-[10px] text-sky-400 uppercase font-mono tracking-wider font-semibold">{{ $currentUser->role ?? 'GUEST' }}</p>
                </div>
            </div>

            <!-- Logout Button -->
            <form action="{{ route('logout', [], false) }}" method="POST" class="inline flex-shrink-0">
                @csrf
                <button type="submit" title="Keluar / Logout" class="p-1.5 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
