<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Tampilkan Daftar Semua Pelabuhan & Terminal Maritim (Slide 05 & 10)
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Location::withCount(['outboundShipments', 'inboundShipments']);

        // Fitur Pencarian berdasarkan nama, kode UN/LOCODE, kota, atau negara
        if ($request->filled('search')) {
            $search = strtoupper(trim($request->search));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('code', 'LIKE', "%{$search}%")
                  ->orWhere('city', 'LIKE', "%{$search}%")
                  ->orWhere('country', 'LIKE', "%{$search}%");
            });
        }

        // Filter Tipe Lokasi (Port, Terminal, Hub)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter Status Aktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $locations = $query->orderBy('name', 'asc')->paginate(10);

        $stats = [
            'total'    => Location::count(),
            'active'   => Location::where('is_active', true)->count(),
            'inactive' => Location::where('is_active', false)->count(),
            'ports'    => Location::where('type', 'port')->count(),
        ];

        return view('locations.index', compact('locations', 'stats', 'user'));
    }

    /**
     * Tampilkan Form Pendaftaran Pelabuhan Baru (Slide 05: Admin & Operator)
     */
    public function create()
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak. Hanya Administrator atau Operator yang berhak mendaftarkan pelabuhan baru.');
        }

        return view('locations.create', compact('user'));
    }

    /**
     * Simpan Pelabuhan Baru ke Database
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'code'      => 'required|string|max:10|regex:/^[A-Z0-9]+$/|unique:locations,code',
            'type'      => 'required|string|in:port,terminal,hub,warehouse',
            'city'      => 'required|string|max:100',
            'country'   => 'required|string|max:100',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required'      => 'Nama pelabuhan/terminal wajib diisi.',
            'code.required'      => 'Kode UN/LOCODE wajib diisi.',
            'code.regex'         => 'Kode lokasi hanya boleh berisi huruf kapital dan angka (misal: IDTPP, SGSIN, NLRTM).',
            'code.unique'        => 'Kode pelabuhan ini sudah terdaftar di sistem.',
            'latitude.required'  => 'Titik koordinat Latitude wajib ditentukan untuk peta Leaflet.',
            'longitude.required' => 'Titik koordinat Longitude wajib ditentukan untuk peta Leaflet.',
            'latitude.between'   => 'Koordinat Latitude harus berada di antara -90 dan 90 derajat.',
            'longitude.between'  => 'Koordinat Longitude harus berada di antara -180 dan 180 derajat.',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active');

        $location = Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', "Pelabuhan {$location->name} ({$location->code}) berhasil ditambahkan ke jaringan pelayaran global CargoTrace!");
    }

    /**
     * Tampilkan Form Edit Data Pelabuhan
     */
    public function edit(Location $location)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        return view('locations.edit', compact('location', 'user'));
    }

    /**
     * Perbarui Data Pelabuhan di Database
     */
    public function update(Request $request, Location $location)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name'      => 'required|string|max:150',
            'code'      => 'required|string|max:10|regex:/^[A-Z0-9]+$/|unique:locations,code,' . $location->id,
            'type'      => 'required|string|in:port,terminal,hub,warehouse',
            'city'      => 'required|string|max:100',
            'country'   => 'required|string|max:100',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required'      => 'Nama pelabuhan/terminal wajib diisi.',
            'code.required'      => 'Kode UN/LOCODE wajib diisi.',
            'code.regex'         => 'Kode lokasi hanya boleh berisi huruf kapital dan angka.',
            'code.unique'        => 'Kode pelabuhan ini sudah dipakai oleh lokasi lain.',
            'latitude.required'  => 'Titik koordinat Latitude wajib diisi.',
            'longitude.required' => 'Titik koordinat Longitude wajib diisi.',
            'latitude.between'   => 'Koordinat Latitude harus berada di antara -90 dan 90 derajat.',
            'longitude.between'  => 'Koordinat Longitude harus berada di antara -180 dan 180 derajat.',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active');

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', "Data pelabuhan {$location->name} ({$location->code}) berhasil diperbarui!");
    }

    /**
     * Toggle Status Aktif / Nonaktif Pelabuhan
     */
    public function toggleStatus(Location $location)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        $location->update([
            'is_active' => ! $location->is_active,
        ]);

        $statusText = $location->is_active ? 'diaktifkan kembali' : 'dinonaktifkan sementara';

        return redirect()->back()
            ->with('success', "Pelabuhan {$location->name} berhasil {$statusText}.");
    }

    /**
     * Hapus Pelabuhan (Hanya jika belum memiliki riwayat pengiriman kargo)
     */
    public function destroy(Location $location)
    {
        $user = auth()->user();

        if (! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang berhak menghapus data pelabuhan.');
        }

        $shipmentCount = $location->outboundShipments()->count() + $location->inboundShipments()->count();

        if ($shipmentCount > 0) {
            return redirect()->back()->with('error', "Pelabuhan {$location->name} tidak dapat dihapus karena sudah terkait dengan {$shipmentCount} riwayat pengiriman kargo. Anda dapat menonaktifkan statusnya saja.");
        }

        $name = $location->name;
        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', "Pelabuhan {$name} berhasil dihapus dari sistem.");
    }
}
