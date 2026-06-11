<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil semua perangkat (device) beserta data pengukuran terakhirnya
        $devices = Device::with(['measurements' => function($query) {
            $query->latest()->take(1); // Ambil 1 data terbaru untuk tiap device
        }])->get();

        return view('dashboard', compact('devices'));
    }
}
