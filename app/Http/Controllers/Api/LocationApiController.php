<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationApiController extends Controller
{
    /**
     * GET /api/v1/locations & GET /api/locations
     * Slide 12: Endpoint daftar lokasi / pelabuhan
     */
    public function index(Request $request)
    {
        $query = Location::query();

        if ($request->boolean('active_only', true)) {
            $query->where('is_active', true);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        $locations = $query->orderBy('name', 'asc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pelabuhan & lokasi kargo berhasil diambil.',
            'data'    => $locations,
        ], 200);
    }

    /**
     * POST /api/v1/locations & POST /api/locations
     * Slide 12: Endpoint pendaftaran lokasi / pelabuhan baru (Admin / Operator)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // Otorisasi: Hanya Admin atau Operator yang boleh menambah lokasi
        if (! $user || (! $user->isAdmin() && ! $user->isOperator())) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak (403 Forbidden). Hanya Administrator atau Operator yang berhak mendaftarkan pelabuhan baru.',
            ], 403);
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
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $validated['is_active'] ?? true;

        $location = Location::create($validated);

        return response()->json([
            'success' => true,
            'message' => "Pelabuhan {$location->name} ({$location->code}) berhasil didaftarkan.",
            'data'    => $location,
        ], 201);
    }
}
