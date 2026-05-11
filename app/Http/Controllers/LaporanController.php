<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Pengiriman;
use App\Models\Produksi;
use App\Models\Gudang;
use App\Models\Lahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        // Summary stats
        $queryMasuk = BarangMasuk::query();
        $queryKeluar = BarangKeluar::query();
        $queryKirim = Pengiriman::query();
        $queryProduksi = Produksi::query();

        if ($periode === 'bulanan') {
            $queryMasuk->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            $queryKeluar->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            $queryKirim->whereMonth('tanggal_kirim', $bulan)->whereYear('tanggal_kirim', $tahun);
            $queryProduksi->whereMonth('tanggal_produksi', $bulan)->whereYear('tanggal_produksi', $tahun);
        } else {
            $queryMasuk->whereYear('tanggal', $tahun);
            $queryKeluar->whereYear('tanggal', $tahun);
            $queryKirim->whereYear('tanggal_kirim', $tahun);
            $queryProduksi->whereYear('tanggal_produksi', $tahun);
        }

        $totalMasuk = $queryMasuk->sum('jumlah_kg');
        $totalKeluar = $queryKeluar->sum('jumlah_kg');
        $totalKirim = $queryKirim->sum('jumlah_kg');
        $totalProduksi = $queryProduksi->sum('jumlah_kg');
        $jumlahPengiriman = $queryKirim->count();

        // Per-lahan breakdown
        $perLahan = BarangMasuk::select('lahan_id', DB::raw('SUM(jumlah_kg) as total_kg'), DB::raw('COUNT(*) as jumlah_transaksi'))
            ->when($periode === 'bulanan', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            }, function ($q) use ($tahun) {
                $q->whereYear('tanggal', $tahun);
            })
            ->groupBy('lahan_id')
            ->with('lahan')
            ->get();

        // Gudang status
        $gudangs = Gudang::where('is_active', true)->get();

        // Daily chart data
        $chartData = BarangMasuk::select(
                DB::raw('DATE(tanggal) as tanggal_chart'),
                DB::raw('SUM(jumlah_kg) as total_kg')
            )
            ->when($periode === 'bulanan', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            }, function ($q) use ($tahun) {
                $q->whereYear('tanggal', $tahun);
            })
            ->groupBy('tanggal_chart')
            ->orderBy('tanggal_chart')
            ->get();

        return view('laporan.index', compact(
            'periode', 'bulan', 'tahun',
            'totalMasuk', 'totalKeluar', 'totalKirim', 'totalProduksi', 'jumlahPengiriman',
            'perLahan', 'gudangs', 'chartData'
        ));
    }
}
