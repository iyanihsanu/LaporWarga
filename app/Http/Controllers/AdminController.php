<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $laporans = Laporan::latest()->get();
        return view('admin.dashboard', compact('laporans'));
    }

    public function destroy(Laporan $laporan)
    {
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }
        $laporan->delete();
        return back()->with('success', 'Laporan berhasil dihapus');
    }

    public function updateStatus(Request $request, Laporan $laporan)
    {
        $validated = $request->validate(['status' => 'required|in:Dikirim,Diproses,Selesai']);
        $laporan->update(['status' => $validated['status']]);
        return back()->with('success', 'Status laporan diperbarui');
    }
}
