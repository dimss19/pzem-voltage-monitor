<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    /**
     * Mengirim response standard JSON.
     */
    private function sendResponse($status, $message, $data = null, $code = 200)
    {
        $response = [
            'status' => $status,
            'message' => $message,
            'timestamp' => now()->toDateTimeString()
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    /**
     * Handler POST: Simpan data dari ESP32.
     */
    public function store(Request $request)
    {
        // Mendukung data berupa JSON atau URL-encoded
        $data = $request->isJson() ? $request->json()->all() : $request->all();

        $validator = Validator::make($data, [
            'device_id' => 'required|string',
            'voltage' => 'nullable|numeric',
            'current' => 'nullable|numeric',
            'power' => 'nullable|numeric',
            'energy' => 'nullable|numeric',
            'frequency' => 'nullable|numeric',
            'power_factor' => 'nullable|numeric',
            'status' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendResponse('error', 'Validation failed: ' . implode(', ', $validator->errors()->all()), null, 400);
        }

        $sensorData = SensorData::create([
            'device_id' => $data['device_id'],
            'voltage' => $data['voltage'] ?? null,
            'current' => $data['current'] ?? null,
            'power' => $data['power'] ?? null,
            'energy' => $data['energy'] ?? null,
            'frequency' => $data['frequency'] ?? null,
            'power_factor' => $data['power_factor'] ?? null,
            'status' => $data['status'] ?? null,
            'created_at' => now(), // Catat waktu lokal saat diterima
        ]);

        if ($sensorData) {
            return $this->sendResponse('success', 'Data saved successfully', ['id' => $sensorData->id]);
        }

        return $this->sendResponse('error', 'Failed to save data', null, 500);
    }

    /**
     * Handler GET: Ambil data dari DB.
     */
    public function index(Request $request)
    {
        $deviceId = $request->query('device_id');
        $limit = intval($request->query('limit', 10));

        $query = SensorData::query();

        if (!empty($deviceId)) {
            $query->where('device_id', $deviceId);
        }

        $records = $query->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return $this->sendResponse('success', 'Data retrieved successfully', $records);
    }

    /**
     * Handler DELETE: Hapus data by ID.
     */
    public function destroy(Request $request, $id = null)
    {
        // Dukung hapus via ID di URL atau parameter query seperti native PHP
        $targetId = $id ?? $request->query('id');

        if (empty($targetId) || intval($targetId) <= 0) {
            return $this->sendResponse('error', 'Valid id is required', null, 400);
        }

        $record = SensorData::find($targetId);

        if (!$record) {
            return $this->sendResponse('error', 'Data not found', null, 404);
        }

        if ($record->delete()) {
            return $this->sendResponse('success', 'Data deleted successfully');
        }

        return $this->sendResponse('error', 'Failed to delete data', null, 500);
    }

    /**
     * Handler GET: Mendapatkan status relay ter-update untuk perangkat (colokan.ino).
     */
    public function getStatus()
    {
        $latest = SensorData::orderBy('created_at', 'desc')->first();

        // Mengembalikan format JSON yang didukung oleh ESP32 sketch
        // Format: {"status": "1"} atau {"status": "0"}
        return response()->json([
            'status' => $latest && $latest->status !== null ? $latest->status : '0'
        ]);
    }
}
