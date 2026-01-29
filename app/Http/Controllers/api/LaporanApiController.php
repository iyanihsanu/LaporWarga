<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;

class LaporanApiController extends Controller
{
    public function index()
    {
        return response()->json(Laporan::latest()->get());
    }

    public function store(Request $request)
    {
        $laporan = Laporan::create($request->all());
        return response()->json($laporan, 201);
    }

    public function show(Laporan $laporan)
    {
        return response()->json($laporan);
    }

    public function update(Request $request, Laporan $laporan)
    {
        $laporan->update($request->all());
        return response()->json($laporan);
    }

    public function destroy(Laporan $laporan)
    {
        $laporan->delete();
        return response()->json(['message' => 'Laporan dihapus']);
    }
}
