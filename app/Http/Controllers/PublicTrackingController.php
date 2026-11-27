<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use App\Services\TrackingService;
use App\Services\WeatherService;

class PublicTrackingController extends Controller
{
    protected TrackingService $trackingService;
    protected WeatherService $weatherService;

    public function __construct(TrackingService $trackingService, WeatherService $weatherService)
    {
        $this->trackingService = $trackingService;
        $this->weatherService = $weatherService;
    }

    /**
     * Halaman Utama: Form pencarian resi publik & kargo sampel demo
     */
    public function index()
    {
        // Ambil 4 kargo riil di database untuk sampel demo klik-cepat
        $featuredShipments = Shipment::with(['carrier', 'origin', 'destination'])
            ->orderBy('id', 'asc')
            ->take(4)
            ->get();

        // Hitung statistik kargo untuk indikator dashboard
        $stats = [
            'total_shipments' => Shipment::count(),
            'in_transit'      => Shipment::where('current_status', Shipment::STATUS_IN_TRANSIT)->count(),
            'delivered'       => Shipment::where('current_status', Shipment::STATUS_DELIVERED)->count(),
            'delayed'         => Shipment::where('delay_status', 'DELAYED')->count(),
        ];

        return view('public.index', compact('featuredShipments', 'stats'));
    }

    /**
     * Tangani pengiriman form pencarian resi
     */
    public function search(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:50',
        ]);

        $trackingNumber = strtoupper(trim($request->input('tracking_number')));

        return redirect()->route('tracking.show', ['tracking_number' => $trackingNumber]);
    }

    /**
     * Halaman Detail Pelacakan Kargo & Peta Leaflet.js
     */
    public function show(Request $request, string $tracking_number)
    {
        $trackingNumber = strtoupper(trim($tracking_number));

        // Cari kargo beserta seluruh relasi data logistiknya
        $shipment = Shipment::where('tracking_number', $trackingNumber)
            ->with([
                'carrier',
                'origin',
                'destination',
                'items',
                'trackingEvents' => fn($q) => $q->orderBy('event_time', 'asc'),
                'exceptions'     => fn($q) => $q->orderBy('detected_at', 'desc'),
            ])
            ->first();

        // Jika nomor resi tidak ditemukan
        if (! $shipment) {
            return redirect()->route('tracking.index')
                ->with('error', "Nomor resi kargo '{$trackingNumber}' tidak ditemukan dalam basis data.");
        }

        // Posisi checkpoint terakhir kargo
        $latestEvent = $shipment->trackingEvents->last();

        // Tentukan titik pemantauan koordinat GPS aktual kargo (Slide 09)
        $weatherLat = null;
        $weatherLng = null;
        $weatherLocationName = 'Posisi Armada Kapal';

        if ($shipment->current_status === Shipment::STATUS_DELIVERED && $shipment->destination) {
            $weatherLat = (float) $shipment->destination->latitude;
            $weatherLng = (float) $shipment->destination->longitude;
            $weatherLocationName = $shipment->destination->name . ', ' . $shipment->destination->city;
        } elseif ($shipment->current_status === Shipment::STATUS_IN_TRANSIT) {
            if ($latestEvent && $latestEvent->latitude && $latestEvent->longitude) {
                $weatherLat = (float) $latestEvent->latitude;
                $weatherLng = (float) $latestEvent->longitude;
                $weatherLocationName = $latestEvent->location_name ?? 'Jalur Laut Bebas';
            } elseif ($shipment->origin && $shipment->destination) {
                $weatherLat = ((float)$shipment->origin->latitude + (float)$shipment->destination->latitude) / 2;
                $weatherLng = ((float)$shipment->origin->longitude + (float)$shipment->destination->longitude) / 2;
                $weatherLocationName = 'Lintas Laut (' . $shipment->origin->city . ' → ' . $shipment->destination->city . ')';
            }
        } else {
            if ($shipment->origin) {
                $weatherLat = (float) $shipment->origin->latitude;
                $weatherLng = (float) $shipment->origin->longitude;
                $weatherLocationName = $shipment->origin->name . ', ' . $shipment->origin->city;
            }
        }

        // Ambil cuaca live terkini dari Open-Meteo API
        $currentWeather = null;
        if ($weatherLat && $weatherLng) {
            $forceRefresh = $request->boolean('refresh_weather');
            $currentWeather = $this->weatherService->getWeather($weatherLat, $weatherLng, $forceRefresh);
            $currentWeather['location_name'] = $weatherLocationName;
            $currentWeather['latitude'] = $weatherLat;
            $currentWeather['longitude'] = $weatherLng;
        }

        return view('public.track', compact('shipment', 'latestEvent', 'currentWeather'));
    }

    /**
     * Endpoint JSON Fetch API untuk Refresh Cuaca Real-Time tanpa reload halaman (Slide 09 & 14)
     */
    public function liveWeather(Request $request, string $tracking_number)
    {
        $trackingNumber = strtoupper(trim($tracking_number));
        $shipment = Shipment::where('tracking_number', $trackingNumber)
            ->with(['origin', 'destination', 'trackingEvents'])
            ->firstOrFail();

        $latestEvent = $shipment->trackingEvents->last();
        $weatherLat = $latestEvent?->latitude ?? $shipment->destination?->latitude ?? $shipment->origin?->latitude ?? -6.10;
        $weatherLng = $latestEvent?->longitude ?? $shipment->destination?->longitude ?? $shipment->origin?->longitude ?? 106.88;
        $weatherLocationName = $latestEvent?->location_name ?? $shipment->destination?->name ?? $shipment->origin?->name ?? 'Posisi Kapal';

        $weather = $this->weatherService->getWeather((float)$weatherLat, (float)$weatherLng, true);
        $weather['location_name'] = $weatherLocationName;
        $weather['latitude'] = $weatherLat;
        $weather['longitude'] = $weatherLng;

        return response()->json([
            'success' => true,
            'message' => 'Data telemetri cuaca satelit real-time berhasil diperbarui.',
            'data'    => $weather,
        ]);
    }
}