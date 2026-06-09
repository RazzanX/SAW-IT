<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Gudang;
use App\Models\Lahan;
use App\Models\Pengiriman;
use App\Models\Produksi;
use App\Models\Pabrik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();

        return match($user->role) {
            'ceo' => $this->ceoDashboard(),
            'admin' => $this->adminDashboard(),
            'karyawan' => $this->karyawanDashboard($request),
        };
    }

    public function exportMonthlyData()
    {
        $masukBulanan = BarangMasuk::select(
                DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as bulan'),
                DB::raw('SUM(jumlah_kg) as total_masuk_kg')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        $keluarBulanan = BarangKeluar::select(
                DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as bulan'),
                DB::raw('SUM(jumlah_kg) as total_keluar_kg')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        $produksiBulanan = Produksi::select(
                DB::raw('DATE_FORMAT(tanggal_produksi, "%Y-%m") as bulan'),
                DB::raw('SUM(jumlah_kg) as total_produksi_kg')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        $pengirimanBulanan = Pengiriman::select(
                DB::raw('DATE_FORMAT(tanggal_kirim, "%Y-%m") as bulan'),
                DB::raw('COUNT(*) as total_pengiriman'),
                DB::raw('SUM(jumlah_kg) as total_pengiriman_kg')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        $months = collect(array_unique(array_merge(
            $masukBulanan->keys()->toArray(),
            $keluarBulanan->keys()->toArray(),
            $produksiBulanan->keys()->toArray(),
            $pengirimanBulanan->keys()->toArray()
        )))->sort();

        $filename = 'laporan_bulanan_' . now()->format('Ymd_His') . '.xls';

        $html = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8" /></head><body>';
        $html .= '<h2>Laporan Bulanan</h2>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0">';
        $html .= '<thead><tr style="background:#f0f0f0;"><th>Bulan</th><th>Barang Masuk (kg)</th><th>Barang Keluar (kg)</th><th>Produksi (kg)</th><th>Pengiriman</th><th>Jumlah Pengiriman (kg)</th></tr></thead><tbody>';

        foreach ($months as $month) {
            $html .= '<tr>';
            $html .= '<td>' . $month . '</td>';
            $html .= '<td>' . number_format($masukBulanan->get($month)->total_masuk_kg ?? 0, 0, ',', '.') . '</td>';
            $html .= '<td>' . number_format($keluarBulanan->get($month)->total_keluar_kg ?? 0, 0, ',', '.') . '</td>';
            $html .= '<td>' . number_format($produksiBulanan->get($month)->total_produksi_kg ?? 0, 0, ',', '.') . '</td>';
            $html .= '<td>' . number_format($pengirimanBulanan->get($month)->total_pengiriman ?? 0, 0, ',', '.') . '</td>';
            $html .= '<td>' . number_format($pengirimanBulanan->get($month)->total_pengiriman_kg ?? 0, 0, ',', '.') . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        $html .= '</body></html>';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function ceoDashboard()
    {
        $totalBarangMasuk = BarangMasuk::sum('jumlah_kg');
        $totalBarangKeluar = BarangKeluar::sum('jumlah_kg');
        $totalPengiriman = Pengiriman::count();
        $totalProduksi = Produksi::sum('jumlah_kg');

        $gudangs = Gudang::where('is_active', true)->get();
        $gudangs->each->recalculateStok();
        $lahans = Lahan::where('is_active', true)->count();

        // Barang masuk per minggu (8 minggu terakhir)
        $barangMasukMingguan = BarangMasuk::select(
                DB::raw('YEARWEEK(tanggal, 1) as minggu'),
                DB::raw('SUM(jumlah_kg) as total_kg')
            )
            ->where('tanggal', '>=', Carbon::now()->subWeeks(8))
            ->groupBy('minggu')
            ->orderBy('minggu')
            ->get();

        // Barang masuk per bulan (6 bulan terakhir)
        $barangMasukBulanan = BarangMasuk::select(
                DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as bulan'),
                DB::raw('SUM(jumlah_kg) as total_kg')
            )
            ->where('tanggal', '>=', Carbon::now()->subMonths(6))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Pengiriman terbaru
        $pengirimanTerbaru = Pengiriman::with(['gudangAsal', 'pabrikTujuan', 'user'])
            ->latest()
            ->take(5)
            ->get();

        // Barang masuk terbaru
        $barangMasukTerbaru = BarangMasuk::with(['lahan', 'gudang', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.ceo', compact(
            'totalBarangMasuk', 'totalBarangKeluar', 'totalPengiriman',
            'totalProduksi', 'gudangs', 'lahans',
            'barangMasukMingguan', 'barangMasukBulanan',
            'pengirimanTerbaru', 'barangMasukTerbaru'
        ));
    }

    private function adminDashboard()
    {
        $totalUsers = User::count();
        $totalLahans = Lahan::where('is_active', true)->count();
        $totalGudangs = Gudang::where('is_active', true)->count();
        $gudangs = Gudang::where('is_active', true)->get();
        $gudangs->each->recalculateStok();
        
        $pabriks = Pabrik::where('is_active', true)->with(['gudangMentah', 'gudangJadi'])->get();
        $pabriks->each(function($p) {
            if ($p->gudangMentah) $p->gudangMentah->recalculateStok();
            if ($p->gudangJadi) $p->gudangJadi->recalculateStok();
            
            // Summary pengiriman ke pabrik
            $p->totalPengirimanDiterima = Pengiriman::where('pabrik_tujuan_id', $p->id)
                ->where('status', 'diterima')
                ->sum('jumlah_kg');
            $p->totalPengirimanPending = Pengiriman::where('pabrik_tujuan_id', $p->id)
                ->where('status', '!=', 'diterima')
                ->sum('jumlah_kg');
            $p->totalProduksi = Produksi::where('pabrik_id', $p->id)->sum('jumlah_kg');
            $p->availableRaw = max(0, $p->totalPengirimanDiterima - $p->totalProduksi);
        });

        $barangMasukHariIni = BarangMasuk::whereDate('tanggal', today())->sum('jumlah_kg');
        $barangKeluarHariIni = BarangKeluar::whereDate('tanggal', today())->sum('jumlah_kg');
        $pengirimanPending = Pengiriman::where('status', 'pending')->count();

        return view('dashboard.admin', compact(
            'totalUsers', 'totalLahans', 'totalGudangs', 'gudangs', 'pabriks',
            'barangMasukHariIni', 'barangKeluarHariIni', 'pengirimanPending'
        ));
    }

    private function karyawanDashboard(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();

        $query = BarangMasuk::where('user_id', $user->id)->with(['lahan', 'gudang'])->latest();

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        // If no filter provided, default to today
        if (! $request->filled('tanggal_dari') && ! $request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', today());
        }

        $inputHistory = $query->get();

        $totalInputHariIni = BarangMasuk::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->sum('jumlah_kg');

        $totalInputBulanIni = BarangMasuk::where('user_id', $user->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah_kg');

        $lahans = Lahan::where('is_active', true)->get();
        $gudangTransit = Gudang::where('tipe', 'transit')->where('is_active', true)->first();
        $pabriks = Pabrik::where('is_active', true)->get();
        $gudangJadi = Gudang::where('tipe', 'bahan_jadi')->where('is_active', true)->get();

        return view('dashboard.karyawan', compact(
            'inputHistory', 'totalInputHariIni', 'totalInputBulanIni',
            'lahans', 'gudangTransit', 'pabriks', 'gudangJadi'
        ));
    }
}
