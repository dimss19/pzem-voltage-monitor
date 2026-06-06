<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard pemantau energi.
     */
    public function index()
    {
        // 1. Ambil data terbaru dari sensor
        $latestData = SensorData::orderBy('created_at', 'desc')->first();

        // 2. Ambil data sensor 24 jam terakhir untuk chart
        $chartData = SensorData::where('created_at', '>=', now()->subHours(24))
            ->orderBy('created_at', 'asc')
            ->get();

        // 3. Hitung statistik hari ini
        $todayStatsRaw = SensorData::selectRaw('
                COUNT(*) as total_readings,
                AVG(power) as avg_power,
                MAX(power) as max_power,
                MAX(energy) - MIN(energy) as energy_today
            ')
            ->whereDate('created_at', now()->toDateString())
            ->first();

        $todayStats = [
            'total_readings' => $todayStatsRaw->total_readings ?? 0,
            'avg_power' => $todayStatsRaw->avg_power ?? 0.0,
            'max_power' => $todayStatsRaw->max_power ?? 0.0,
            'energy_today' => $todayStatsRaw->energy_today ?? 0.0,
        ];

        // 4. Return view dashboard dengan data
        return view('dashboard', compact('latestData', 'chartData', 'todayStats'));
    }
}
