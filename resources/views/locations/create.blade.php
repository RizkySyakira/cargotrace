@extends('layouts.app')

@section('title', 'Daftarkan Pelabuhan / Terminal Baru - CargoTrace')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ route('locations.index') }}" class="inline-flex items-center text-xs font-bold text-sky-600 hover:text-sky-800 transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Pelabuhan
        </a>
    </div>

    <!-- FORM CONTAINER -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Header Form -->
        <div class="p-6 bg-slate-900 text-white">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-sky-500 text-slate-950 font-black flex items-center justify-center">
                    <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight">Pendaftaran Simpul Pelabuhan Baru</h1>
                    <p class="text-xs text-slate-400 mt-0.5">Slide 05, 09 & 12 • Tambahkan pelabuhan laut, terminal kontainer, atau hub logistik</p>
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <form action="{{ route('locations.store', [], false) }}" method="POST" class="p-6 sm:p-8 space-y-6">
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

                <!-- Nama Pelabuhan -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Resmi Pelabuhan / Terminal <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Port of Tanjung Perak, Singapore Seaport Hub" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm font-semibold text-slate-900">
                </div>

                <!-- Kode UN/LOCODE -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Kode UN/LOCODE Resmi (5 Huruf) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="Contoh: IDSUB, SGSIN, NLRTM" maxlength="10" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm font-mono font-bold text-sky-700 uppercase">
                    <p class="text-[11px] text-slate-400 mt-1">Standar kode PBB untuk pelabuhan perdagangan dunia.</p>
                </div>

                <!-- Tipe Lokasi -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Jenis Simpul Logistik <span class="text-rose-500">*</span>
                    </label>
                    <select name="type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm font-semibold text-slate-900">
                        <option value="port" {{ old('type') === 'port' ? 'selected' : '' }}>Pelabuhan Laut (Seaport)</option>
                        <option value="terminal" {{ old('type') === 'terminal' ? 'selected' : '' }}>Terminal Kontainer (Dry Port)</option>
                        <option value="hub" {{ old('type') === 'hub' ? 'selected' : '' }}>Hub Distribusi Maritim</option>
                        <option value="warehouse" {{ old('type') === 'warehouse' ? 'selected' : '' }}>Gudang / CFS Warehouse</option>
                    </select>
                </div>

                <!-- Kota -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Kota Pelabuhan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="city" value="{{ old('city') }}" required placeholder="Contoh: Surabaya, Singapore, Rotterdam" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm text-slate-900">
                </div>

                <!-- Negara -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Negara <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="country" value="{{ old('country') }}" required placeholder="Contoh: Indonesia, Singapore, Netherlands" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm text-slate-900">
                </div>

                <!-- PETA PEMILIHAN KOORDINAT LEAFLET (SLIDE 09) -->
                <div class="sm:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Pilih Titik Koordinat di Peta (Leaflet.js) <span class="text-rose-500">*</span>
                        </label>
                        <span class="text-[11px] text-sky-600 font-semibold">Klik pada peta untuk menaruh pin koordinat otomatis</span>
                    </div>

                    <!-- Wadah Peta Leaflet Picker -->
                    <div id="pickerMap" class="w-full h-64 rounded-xl border border-slate-200 shadow-inner z-10"></div>
                </div>

                <!-- Latitude -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Koordinat Latitude (Garis Lintang) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="any" id="latInput" name="latitude" value="{{ old('latitude', '-7.1994') }}" required placeholder="-7.1994" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm font-mono text-slate-900">
                </div>

                <!-- Longitude -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Koordinat Longitude (Garis Bujur) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="any" id="lngInput" name="longitude" value="{{ old('longitude', '112.7328') }}" required placeholder="112.7328" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm font-mono text-slate-900">
                </div>

                <!-- Status Aktif Checkbox -->
                <div class="sm:col-span-2 pt-2">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 text-sky-600 rounded border-slate-300 focus:ring-sky-500">
                        <span class="text-xs font-bold text-slate-800">
                            Aktifkan status operasional pelabuhan ini untuk rute pengiriman kargo
                        </span>
                    </label>
                </div>

            </div>

            <!-- Footer Tombol Simpan -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('locations.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs shadow-md shadow-sky-600/20 transition cursor-pointer">
                    Simpan Pelabuhan Baru
                </button>
            </div>

        </form>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const defaultLat = parseFloat(document.getElementById('latInput').value) || -7.1994;
    const defaultLng = parseFloat(document.getElementById('lngInput').value) || 112.7328;

    const map = L.map('pickerMap').setView([defaultLat, defaultLng], 5);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    function updateInputs(lat, lng) {
        document.getElementById('latInput').value = lat.toFixed(7);
        document.getElementById('lngInput').value = lng.toFixed(7);
    }

    marker.on('dragend', function (e) {
        const coord = e.target.getLatLng();
        updateInputs(coord.lat, coord.lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateInputs(e.latlng.lat, e.latlng.lng);
    });

    document.getElementById('latInput').addEventListener('input', syncMapFromInputs);
    document.getElementById('lngInput').addEventListener('input', syncMapFromInputs);

    function syncMapFromInputs() {
        const lat = parseFloat(document.getElementById('latInput').value);
        const lng = parseFloat(document.getElementById('lngInput').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.panTo([lat, lng]);
        }
    }
});
</script>
@endpush
