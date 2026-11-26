<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    /**
     * Tampilkan Daftar Semua Carrier / Maskapai Pelayaran (Slide 05 & 10)
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Carrier::withCount('shipments');

        // Fitur Pencarian berdasarkan nama atau kode carrier
        if ($request->filled('search')) {
            $search = strtoupper(trim($request->search));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('code', 'LIKE', "%{$search}%");
            });
        }

        // Filter Status Aktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $carriers = $query->orderBy('name', 'asc')->paginate(10);

        $stats = [
            'total'    => Carrier::count(),
            'active'   => Carrier::where('is_active', true)->count(),
            'inactive' => Carrier::where('is_active', false)->count(),
        ];

        return view('carriers.index', compact('carriers', 'stats', 'user'));
    }

    /**
     * Tampilkan Form Pendaftaran Carrier Baru (Slide 05: Admin & Operator)
     */
    public function create()
    {
        $user = auth()->user();

        // Otorisasi Slide 05: Hanya Admin & Operator yang boleh menambah carrier
        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak. Hanya Administrator atau Operator yang berhak menambah armada pelayaran.');
        }

        return view('carriers.create', compact('user'));
    }

    /**
     * Simpan Carrier Baru ke Database
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'code'          => 'required|string|max:10|regex:/^[A-Z0-9]+$/|unique:carriers,code',
            'contact_email' => 'nullable|email|max:100',
            'contact_phone' => 'nullable|string|max:50',
            'website'       => 'nullable|url|max:255',
            'is_active'     => 'nullable|boolean',
        ], [
            'name.required' => 'Nama maskapai/pelayaran wajib diisi.',
            'code.required' => 'Kode resmi armada wajib diisi.',
            'code.regex'    => 'Kode armada hanya boleh berisi huruf kapital dan angka (misal: MSK, EMC, SMDR).',
            'code.unique'   => 'Kode armada ini sudah terdaftar di sistem.',
            'website.url'   => 'Format alamat website harus valid (diawali http:// atau https://).',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active');

        $carrier = Carrier::create($validated);

        return redirect()->route('carriers.index')->with('success', "Armada pelayaran {$carrier->name} ({$carrier->code}) berhasil ditambahkan ke armada global CargoTrace!");
    }

    /**
     * Tampilkan Form Edit Data Carrier
     */
    public function edit(Carrier $carrier)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        return view('carriers.edit', compact('carrier', 'user'));
    }

    /**
     * Perbarui Data Carrier di Database
     */
    public function update(Request $request, Carrier $carrier)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'code'          => 'required|string|max:10|regex:/^[A-Z0-9]+$/|unique:carriers,code,' . $carrier->id,
            'contact_email' => 'nullable|email|max:100',
            'contact_phone' => 'nullable|string|max:50',
            'website'       => 'nullable|url|max:255',
            'is_active'     => 'nullable|boolean',
        ], [
            'name.required' => 'Nama maskapai/pelayaran wajib diisi.',
            'code.required' => 'Kode armada wajib diisi.',
            'code.regex'    => 'Kode armada hanya boleh berisi huruf kapital dan angka.',
            'code.unique'   => 'Kode armada ini sudah dipakai oleh maskapai lain.',
            'website.url'   => 'Format alamat website harus valid.',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active');

        $carrier->update($validated);

        return redirect()->route('carriers.index')->with('success', "Informasi armada {$carrier->name} ({$carrier->code}) berhasil diperbarui!");
    }

    /**
     * Toggle Status Aktif / Nonaktif Carrier
     */
    public function toggleStatus(Carrier $carrier)
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isOperator()) {
            abort(403, 'Akses ditolak.');
        }

        $carrier->update([
            'is_active' => ! $carrier->is_active,
        ]);

        $statusText = $carrier->is_active ? 'diaktifkan kembali' : 'dinonaktifkan sementara';

        return redirect()->back()->with('success', "Armada {$carrier->name} berhasil {$statusText}.");
    }

    /**
     * Hapus Carrier (Hanya jika belum memiliki riwayat pengiriman)
     */
    public function destroy(Carrier $carrier)
    {
        $user = auth()->user();

        if (! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang berhak menghapus data armada.');
        }

        if ($carrier->shipments()->count() > 0) {
            return redirect()->back()->with('error', "Armada {$carrier->name} tidak dapat dihapus karena sudah memiliki riwayat kargo pengiriman aktif di CargoTrace. Anda dapat menonaktifkan statusnya saja.");
        }

        $name = $carrier->name;
        $carrier->delete();

        return redirect()->route('carriers.index')->with('success', "Armada pelayaran {$name} berhasil dihapus dari sistem.");
    }
}
