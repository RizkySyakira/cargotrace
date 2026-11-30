<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CargoTrace - Global Shipment Visibility')</title>
    
    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        marine: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            700: '#0369a1',
                            900: '#0c4a6e',
                            950: '#082f49',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Leaflet.js CSS untuk Peta Interaktif -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <!-- Chart.js CDN untuk Grafik Visual (Slide 14) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Penyesuaian layer z-index Leaflet agar tidak menimpa dropdown navbar */
        .leaflet-pane { z-index: 10 !important; }
        .leaflet-top, .leaflet-bottom { z-index: 20 !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col antialiased">

    <!-- TOP ACCENT LINE (CARGOTRACE MARITIME TELEMETRY) -->
    <div class="h-0.5 bg-gradient-to-r from-sky-500 via-cyan-400 to-emerald-400 w-full fixed top-0 z-50"></div>

    <!-- TOP NAVIGATION BAR -->
    <header class="bg-slate-950/90 backdrop-blur-md border-b border-slate-800/80 text-white sticky top-0 z-40 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-500 to-cyan-400 flex items-center justify-center shadow-lg shadow-sky-500/25 ring-1 ring-white/20 group-hover:scale-105 transition duration-200">
                            <!-- Icon Kapal Kargo -->
                            <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center space-x-1.5">
                                <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-white via-sky-100 to-sky-400 bg-clip-text text-transparent">
                                    CargoTrace
                                </span>
                                <span class="hidden sm:inline-block text-[9px] uppercase font-mono font-extrabold tracking-widest px-1.5 py-0.2 rounded bg-sky-500/20 text-sky-400 border border-sky-400/30">
                                    v2.0
                                </span>
                            </div>
                            <p class="text-[9px] font-mono uppercase tracking-widest text-slate-400 font-semibold hidden sm:block">Global Maritime Visibility</p>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links & User Authentication Status -->
                <nav class="flex items-center space-x-2 sm:space-x-4">
                    <a href="{{ url('/') }}" class="text-xs sm:text-sm font-semibold px-3 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/80 transition flex items-center space-x-1.5">
                        <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Lacak Resi</span>
                    </a>

                    @auth
                        <!-- JIKA SUDAH LOGIN -->
                        <a href="{{ route('dashboard') }}" class="text-xs sm:text-sm font-bold px-3 py-2 rounded-xl bg-sky-500/15 text-sky-300 hover:bg-sky-500/25 border border-sky-400/30 transition flex items-center space-x-1.5 shadow-sm">
                            <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <div class="hidden sm:flex items-center space-x-2.5 pl-3 border-l border-slate-800 text-xs">
                            <div class="relative">
                                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-sky-500 to-indigo-600 text-white flex items-center justify-center font-bold text-[11px] uppercase shadow-sm">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                                <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 rounded-full bg-emerald-400 ring-2 ring-slate-950"></span>
                            </div>
                            <div class="text-left">
                                <span class="text-slate-200 font-bold block text-xs leading-none">{{ Auth::user()->name }}</span>
                                <span class="uppercase font-mono font-bold text-[9px] text-sky-400 tracking-wider">
                                    {{ Auth::user()->role }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('logout', [], false) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/30 transition flex items-center space-x-1 cursor-pointer">
                                <span>Keluar</span>
                            </button>
                        </form>
                    @else
                        <!-- JIKA BELUM LOGIN (GUEST) -->
                        <a href="{{ route('login') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-cyan-500 hover:from-sky-600 hover:to-cyan-600 text-slate-950 shadow-md shadow-sky-500/25 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span>Masuk / Login</span>
                        </a>
                    @endauth
                </nav>

            </div>
        </div>
    </header>

    <!-- NOTIFICATION FLASH MESSAGES -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center space-x-2 shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center space-x-2 shadow-sm">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    <!-- MAIN PAGE CONTENT (Disuntikkan dari view masing-masing) -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 border-t border-slate-800 text-slate-400 py-8 text-xs mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>CargoTrace Platform &bull; Real-time Maritime Visibility</span>
            </div>
            <p class="text-slate-500">
                UAS Web Programming 2 &bull; Laravel 12 &bull; Leaflet.js &bull; Open-Meteo API
            </p>
        </div>
    </footer>

    <!-- Leaflet.js JS untuk Peta Interaktif -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Slot khusus script per halaman -->
    @stack('scripts')

</body>
</html>