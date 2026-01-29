<?php

namespace App\Http\Controllers;

use App\Models\Laporan;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        return view('dashboard', [
            'total' => Laporan::where('user_id', $userId)->count(),
            'dikirim' => Laporan::where('user_id', $userId)->where('status', 'Dikirim')->count(),
            'diproses' => Laporan::where('user_id', $userId)->where('status', 'Diproses')->count(),
            'selesai' => Laporan::where('user_id', $userId)->where('status', 'Selesai')->count(),
            'latest' => Laporan::where('user_id', $userId)->latest()->take(5)->get()
        ]);
    }
}
