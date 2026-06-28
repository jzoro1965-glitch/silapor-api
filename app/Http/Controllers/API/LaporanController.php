<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = Laporan::where('user_id', $request->user()->id)
                          ->latest()
                          ->get();
        return response()->json(['data' => $laporan]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string',
            'deskripsi' => 'required|string',
            'kategori'  => 'required|string',
            'foto'      => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan', 'public');
        }

        $laporan = Laporan::create([
            'user_id'   => $request->user()->id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori'  => $request->kategori,
            'foto'      => $fotoPath,
        ]);

        return response()->json(['message' => 'Laporan berhasil dibuat', 'data' => $laporan], 201);
    }

    public function show(Request $request, $id)
    {
        $laporan = Laporan::where('user_id', $request->user()->id)->findOrFail($id);
        return response()->json(['data' => $laporan]);
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::where('user_id', $request->user()->id)->findOrFail($id);

        $laporan->update($request->only(['judul', 'deskripsi', 'kategori', 'status']));

        return response()->json(['message' => 'Laporan berhasil diupdate', 'data' => $laporan]);
    }

    public function destroy(Request $request, $id)
    {
        $laporan = Laporan::where('user_id', $request->user()->id)->findOrFail($id);
        if ($laporan->foto) Storage::disk('public')->delete($laporan->foto);
        $laporan->delete();
        return response()->json(['message' => 'Laporan berhasil dihapus']);
    }
}