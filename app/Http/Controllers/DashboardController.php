<?php

namespace App\Http\Controllers;

use App\Models\Inspeksi;
use App\Models\Kerusakan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isQc = $user->role === 'qc';

        // Filter query: Karyawan QC hanya melihat data miliknya sendiri
        $baseQuery = Inspeksi::query();
        if ($isQc) {
            $baseQuery->where('user_id', $user->id);
        }

        $totalInspeksi    = (clone $baseQuery)->count();
        $lolosQc          = (clone $baseQuery)->where('status_keputusan', 'Lolos QC')->count();
        $perbaikanMandiri = (clone $baseQuery)->where('status_keputusan', 'Perbaikan Mandiri')->count();
        $returSupplier    = (clone $baseQuery)->where('status_keputusan', 'Retur Supplier')->count();

        // Data Grafik 1: Distribusi Status Keputusan
        $chartKeputusan = [$lolosQc, $perbaikanMandiri, $returSupplier];

        // Data Grafik 2: Statistik Jenis Kerusakan Terdeteksi (P01 - P08)
        $kerusakanStat = (clone $baseQuery)
            ->whereNotNull('kode_kerusakan_utama')
            ->select('kode_kerusakan_utama', DB::raw('count(*) as total'))
            ->groupBy('kode_kerusakan_utama')
            ->pluck('total', 'kode_kerusakan_utama');

        $daftarKerusakan = Kerusakan::orderBy('kode')->get();
        $chartKerusakanLabels = $daftarKerusakan->pluck('kode')->toArray();
        $chartKerusakanData   = $daftarKerusakan->map(fn($k) => $kerusakanStat[$k->kode] ?? 0)->toArray();

        $inspeksiTerbaru = (clone $baseQuery)
            ->with(['user', 'kerusakanUtama'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'isQc',
            'totalInspeksi',
            'lolosQc',
            'perbaikanMandiri',
            'returSupplier',
            'chartKeputusan',
            'chartKerusakanLabels',
            'chartKerusakanData',
            'inspeksiTerbaru'
        ));
    }
}