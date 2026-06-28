<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            'super_admin' => $this->superAdminDashboard(),
            'admin'       => $this->adminDashboard(),
            'petugas'     => $this->petugasDashboard(),
            default       => $this->wargaDashboard(),
        };
    }

    private function wargaDashboard()
    {
        $userId  = Auth::id();
        $total   = Laporan::where('user_id', $userId)->count();
        $pending = Laporan::where('user_id', $userId)->where('status', 'pending')->count();
        $proses  = Laporan::where('user_id', $userId)->whereIn('status', ['diverifikasi', 'diproses'])->count();
        $selesai = Laporan::where('user_id', $userId)->where('status', 'selesai')->count();
        $terbaru = Laporan::where('user_id', $userId)->latest()->take(5)->get();

        return view('dashboard.warga', compact('total', 'pending', 'proses', 'selesai', 'terbaru'));
    }

    private function petugasDashboard()
    {
        $userId      = Auth::id();
        $total       = Laporan::where('petugas_id', $userId)->count();
        $diproses    = Laporan::where('petugas_id', $userId)->where('status', 'diproses')->count();
        $selesai     = Laporan::where('petugas_id', $userId)->where('status', 'selesai')->count();
        $terbaru     = Laporan::where('petugas_id', $userId)->latest()->take(5)->get();

        return view('dashboard.petugas', compact('total', 'diproses', 'selesai', 'terbaru'));
    }

    private function adminDashboard()
    {
        $total        = Laporan::count();
        $pending      = Laporan::where('status', 'pending')->count();
        $diverifikasi = Laporan::where('status', 'diverifikasi')->count();
        $ditolak      = Laporan::where('status', 'ditolak')->count();
        $diproses     = Laporan::where('status', 'diproses')->count();
        $selesai      = Laporan::where('status', 'selesai')->count();
        $terbaru      = Laporan::with('user', 'petugas')->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'total', 'pending', 'diverifikasi', 'ditolak', 'diproses', 'selesai', 'terbaru'
        ));
    }

    private function superAdminDashboard()
    {
        $totalLaporan = Laporan::count();
        $totalUser    = User::count();
        $totalWarga   = User::where('role', 'warga')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalAdmin   = User::whereIn('role', ['admin', 'super_admin'])->count();
        $pending      = Laporan::where('status', 'pending')->count();
        $terbaru      = Laporan::with('user', 'petugas')->latest()->take(5)->get();

        return view('dashboard.super_admin', compact(
            'totalLaporan', 'totalUser', 'totalWarga', 'totalPetugas', 'totalAdmin', 'pending', 'terbaru'
        ));
    }
}
