<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierApiController extends Controller
{
    /**
     * GET /api/v1/carriers & GET /api/carriers
     * Slide 12: Endpoint daftar carrier
     */
    public function index(Request $request)
    {
        $query = Carrier::query();

        if ($request->boolean('active_only', true)) {
            $query->where('is_active', true);
        }

        $carriers = $query->orderBy('name', 'asc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar armada pelayaran (carriers) berhasil diambil.',
            'data'    => $carriers,
        ], 200);
    }

    /**
     * POST /api/v1/carriers & POST /api/carriers
     * Slide 12: Endpoint pendaftaran carrier baru (Admin / Operator)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // Otorisasi: Hanya Admin atau Operator yang boleh menambah carrier
        if (! $user || (! $user->isAdmin() && ! $user->isOperator())) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak (403 Forbidden). Hanya Administrator atau Operator yang berhak mendaftarkan carrier baru.',
            ], 403);
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'code'          => 'required|string|max:10|regex:/^[A-Z0-9]+$/|unique:carriers,code',
            'contact_email' => 'nullable|email|max:100',
            'contact_phone' => 'nullable|string|max:50',
            'website'       => 'nullable|url|max:255',
            'is_active'     => 'nullable|boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $validated['is_active'] ?? true;

        $carrier = Carrier::create($validated);

        return response()->json([
            'success' => true,
            'message' => "Carrier {$carrier->name} ({$carrier->code}) berhasil didaftarkan.",
            'data'    => $carrier,
        ], 201);
    }
}
