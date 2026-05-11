<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Gudang;
use App\Models\Lahan;
use App\Models\Pengiriman;
use App\Models\Produksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match($user->role) {
            'ceo' => $this->ceoDashboard(),
            'admin' => $this->adminDashboard(),
            'karyawan' => $this->karyawanDashboard(),
        };
    }

    private function ceoDashboard()
    {
        $totalBarangMasuk = BarangMasuk::sum('jumlah_kg');
        $totalBarangKeluar = BarangKeluar::sum('jumlah_kg');
        $totalPengiriman = Pengiriman::count();
        $totalProduksi = Produksi::sum('jumlah_kg');

        $gudangs = Gudang::where('is_active', true)->get();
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

        $barangMasukHariIni = BarangMasuk::whereDate('tanggal', today())->sum('jumlah_kg');
        $barangKeluarHariIni = BarangKeluar::whereDate('tanggal', today())->sum('jumlah_kg');
        $pengirimanPending = Pengiriman::where('status', 'pending')->count();

        $aktivitasTerbaru = BarangMasuk::with(['lahan', 'gudang', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers', 'totalLahans', 'totalGudangs', 'gudangs',
            'barangMasukHariIni', 'barangKeluarHariIni', 'pengirimanPending',
            'aktivitasTerbaru'
        ));
    }

    private function karyawanDashboard()
    {
        $user = auth()->user();

        $inputHariIni = BarangMasuk::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->with(['lahan', 'gudang'])
            ->latest()
            ->get();

        $totalInputHariIni = $inputHariIni->sum('jumlah_kg');
        $totalInputBulanIni = BarangMasuk::where('user_id', $user->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah_kg');

        $lahans = Lahan::where('is_active', true)->get();
        $gudangTransit = Gudang::where('tipe', 'transit')->where('is_active', true)->get();

        return view('dashboard.karyawan', compact(
            'inputHariIni', 'totalInputHariIni', 'totalInputBulanIni',
            'lahans', 'gudangTransit'
        ));
    }
}
