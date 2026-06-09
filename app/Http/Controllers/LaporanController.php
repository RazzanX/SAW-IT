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
        $gudangs->each->recalculateStok();

        // Combined chart data: masuk, keluar, kirim, produksi per date
        $masuk = BarangMasuk::select(DB::raw('DATE(tanggal) as d'), DB::raw('SUM(jumlah_kg) as total'))
            ->when($periode === 'bulanan', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            }, function ($q) use ($tahun) {
                $q->whereYear('tanggal', $tahun);
            })
            ->groupBy('d')
            ->pluck('total', 'd')->toArray();

        $keluar = BarangKeluar::select(DB::raw('DATE(tanggal) as d'), DB::raw('SUM(jumlah_kg) as total'))
            ->when($periode === 'bulanan', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            }, function ($q) use ($tahun) {
                $q->whereYear('tanggal', $tahun);
            })
            ->groupBy('d')
            ->pluck('total', 'd')->toArray();

        $kirim = Pengiriman::select(DB::raw('DATE(tanggal_kirim) as d'), DB::raw('SUM(jumlah_kg) as total'))
            ->when($periode === 'bulanan', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal_kirim', $bulan)->whereYear('tanggal_kirim', $tahun);
            }, function ($q) use ($tahun) {
                $q->whereYear('tanggal_kirim', $tahun);
            })
            ->groupBy('d')
            ->pluck('total', 'd')->toArray();

        $produksi = Produksi::select(DB::raw('DATE(tanggal_produksi) as d'), DB::raw('SUM(jumlah_kg) as total'))
            ->when($periode === 'bulanan', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal_produksi', $bulan)->whereYear('tanggal_produksi', $tahun);
            }, function ($q) use ($tahun) {
                $q->whereYear('tanggal_produksi', $tahun);
            })
            ->groupBy('d')
            ->pluck('total', 'd')->toArray();

        $allDates = collect(array_keys($masuk) + array_keys($keluar) + array_keys($kirim) + array_keys($produksi))->unique()->sort()->values()->all();

        $chartData = collect($allDates)->map(function ($d) use ($masuk, $keluar, $kirim, $produksi) {
            return [
                'tanggal_chart' => $d,
                'masuk' => isset($masuk[$d]) ? (float) $masuk[$d] : 0,
                'keluar' => isset($keluar[$d]) ? (float) $keluar[$d] : 0,
                'kirim' => isset($kirim[$d]) ? (float) $kirim[$d] : 0,
                'produksi' => isset($produksi[$d]) ? (float) $produksi[$d] : 0,
            ];
        })->toArray();

        return view('laporan.index', compact(
            'periode', 'bulan', 'tahun',
            'totalMasuk', 'totalKeluar', 'totalKirim', 'totalProduksi', 'jumlahPengiriman',
            'perLahan', 'gudangs', 'chartData'
        ));
    }
}
