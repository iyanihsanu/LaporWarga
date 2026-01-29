<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanWebController extends Controller
{
    public function index()
    {
        $laporans = Laporan::where('user_id', Auth::id())->latest()->get();
        return view('laporans.index', compact('laporans'));
    }

    public function create()
    {
        return view('laporans.create');
    }

    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Store method reached', $request->all());

        $validatedData = $request->validate([
            'kategori' => 'required',
            'lokasi' => 'required',
            'tanggal' => 'required|date',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan', 'public');
            \Illuminate\Support\Facades\Log::info('Foto uploaded: ' . $fotoPath);
        }

        Laporan::create([
            'user_id' => Auth::id(),
            'kategori' => $validatedData['kategori'],
            'lokasi' => $validatedData['lokasi'],
            'tanggal' => $validatedData['tanggal'],
            'deskripsi' => $validatedData['deskripsi'],
            'foto' => $fotoPath,
            'status' => 'Dikirim',
            'latitude' => $validatedData['latitude'] ?? null,
            'longitude' => $validatedData['longitude'] ?? null,
        ]);

        \Illuminate\Support\Facades\Log::info('Laporan created successfully');

        return redirect()->route('dashboard');
    }


    public function edit(Laporan $laporan)
    {
        // Ensure user owns the report
        if ($laporan->user_id !== Auth::id()) {
            abort(403);
        }
        return view('laporans.edit', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        // Ensure user owns the report
        if ($laporan->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kategori' => 'required',
            'lokasi' => 'required',
            'tanggal' => 'required|date',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $data = $request->only('kategori', 'lokasi', 'tanggal', 'deskripsi', 'latitude', 'longitude');

        if ($request->hasFile('foto')) {
            if ($laporan->foto) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($laporan->foto);
            }
            $data['foto'] = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->update($data);

        return redirect()->route('laporans.index')->with('success', 'Laporan berhasil diperbarui');
    }
}
