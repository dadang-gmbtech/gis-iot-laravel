<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\SoilMeasurement;

class MeasurementController extends Controller
{
    public function store(Request $request)
    {
        //validasi data masuk
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'ph_level' => 'nullable|numeric',
            'moisture' => 'nullable|numeric',
            'temperature' => 'nullable|numeric',
            'nitrogen' => 'nullable|numeric',
            'phosphorus' => 'nullable|numeric',
            'potassium' => 'nullable|numeric',
        ]);
        //simpan data pengukuran ke databas
        $measurement = SoilMeasurement::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pengukuran berhasil disimpan',
            'data' => $measurement
        ], 201);
    }
}
