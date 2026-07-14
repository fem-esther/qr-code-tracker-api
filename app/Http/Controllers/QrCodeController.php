<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public function index()
    {
        return QrCode::withCount('scans')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url',
            'metadata' => 'sometimes|array'
        ]);

        $qrCode = QrCode::create([
            'identifier' => \Illuminate\Support\Str::uuid(),
            'target_url' => $validated['url'],
            'metadata' => $validated['metadata'] ?? []
        ]);

        return response()->json([
            'data' => $qrCode,
            'redirect_url' => route('api.qr-codes.show', $qrCode->identifier),
            'stats_url' => route('api.qr-codes.stats', $qrCode->identifier)
        ]);
    }

    public function show($identifier)
    {
        return QrCode::where('identifier', $identifier)
            ->firstOrFail();
    }

    public function stats($identifier)
    {
        $qrCode = QrCode::with(['scans' => function ($query) {
            $query->latest()->limit(10);
        }])->where('identifier', $identifier)
            ->firstOrFail();

        return response()->json([
            'total_scans' => $qrCode->scans_count,
            'scans_by_device' => $qrCode->scans->groupBy('device_type')->map->count(),
            'last_scan' => $qrCode->scans->first()->created_at ?? null,
            'recent_scans' => $qrCode->scans
        ]);
    }
}
