<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    // ─── WARGA ──────────────────────────────────────────────────────

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdminOrAbove()) {
            $laporan = Laporan::with('user', 'petugas')->latest()->get();
            return view('laporan.admin.index', compact('laporan'));
        }

        if ($user->isPetugas()) {
            $laporan = Laporan::with('user')
                ->where('petugas_id', $user->id)
                ->latest()->get();
            return view('laporan.petugas.index', compact('laporan'));
        }

        // warga: hanya lihat milik sendiri
        $laporan = Laporan::where('user_id', $user->id)->latest()->get();
        return view('laporan.warga.index', compact('laporan'));
    }

    public function create()
    {
        return view('laporan.warga.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori'  => 'required|string',
            'foto'      => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan', 'public');
        }

        Laporan::create([
            'user_id'   => Auth::id(),
            'judul'     => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'kategori'  => $validated['kategori'],
            'status'    => 'pending',
            'foto'      => $fotoPath,
        ]);

        return redirect()->route('web.laporan.index')->with('success', 'Laporan berhasil dikirim!');
    }

    public function show(string $id)
    {
        $user    = Auth::user();
        $laporan = Laporan::with('user', 'petugas')->findOrFail($id);

        // Batasi akses: warga hanya bisa lihat miliknya
        if ($user->isWarga() && $laporan->user_id !== $user->id) {
            abort(403);
        }

        // Petugas hanya bisa lihat yang di-assign
        if ($user->isPetugas() && $laporan->petugas_id !== $user->id) {
            abort(403);
        }

        return view('laporan.show', compact('laporan'));
    }

    public function edit(Laporan $laporan)
    {
        $user = Auth::user();
        abort_if($user->isWarga() && $laporan->user_id !== $user->id, 403);

        return view('laporan.warga.edit', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $user = Auth::user();
        abort_if($user->isWarga() && $laporan->user_id !== $user->id, 403);

        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori'  => 'required|string',
        ]);

        $laporan->update($validated);

        return redirect()->route('web.laporan.index')->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy(Laporan $laporan)
    {
        $user = Auth::user();
        abort_if($user->isWarga() && $laporan->user_id !== $user->id, 403);
        abort_if($user->isPetugas(), 403);

        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }
        $laporan->delete();

        return redirect()->route('web.laporan.index')->with('success', 'Laporan dihapus.');
    }

    // ─── ADMIN ──────────────────────────────────────────────────────

    /** Verifikasi laporan (admin) */
    public function verifikasi(Request $request, Laporan $laporan)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $laporan->update([
            'status'        => 'diverifikasi',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Laporan berhasil diverifikasi.');
    }

    /** Tolak laporan (admin) */
    public function tolak(Request $request, Laporan $laporan)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $laporan->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Laporan ditolak.');
    }

    /** Assign petugas (admin) */
    public function assign(Request $request, Laporan $laporan)
    {
        $request->validate([
            'petugas_id' => 'required|exists:users,id',
        ]);

        $petugas = User::findOrFail($request->petugas_id);
        abort_if(! $petugas->isPetugas(), 422, 'User bukan petugas.');

        $laporan->update([
            'petugas_id' => $request->petugas_id,
            'status'     => 'diverifikasi',
        ]);

        return back()->with('success', 'Laporan berhasil di-assign ke ' . $petugas->name . '.');
    }

    // ─── PETUGAS ────────────────────────────────────────────────────

    /** Update progress/status (petugas) */
    public function updateStatus(Request $request, Laporan $laporan)
    {
        abort_if($laporan->petugas_id !== Auth::id(), 403);

        $request->validate([
            'status'           => 'required|in:diproses,selesai',
            'catatan_petugas'  => 'nullable|string|max:500',
        ]);

        $laporan->update([
            'status'          => $request->status,
            'catatan_petugas' => $request->catatan_petugas,
        ]);

        return back()->with('success', 'Status laporan diperbarui.');
    }
}
