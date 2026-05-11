@extends('layouts.app')
@section('title', 'Dashboard Karyawan')
@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-clipboard-check"></i></div>
        <div class="stat-value">{{ number_format($totalInputHariIni, 0, ',', '.') }} kg</div>
        <div class="stat-label">Input Hari Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-value">{{ number_format($totalInputBulanIni, 0, ',', '.') }} kg</div>
        <div class="stat-label">Input Bulan Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-list"></i></div>
        <div class="stat-value">{{ $inputHariIni->count() }}</div>
        <div class="stat-label">Transaksi Hari Ini</div>
    </div>
</div>

<!-- Quick Input Form -->
<div class="card">
    <div class="card-header"><h3>⚡ Input Cepat Barang Masuk</h3></div>
    <div class="card-body">
        <form action="{{ route('barang-masuk.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="lahan_id">Asal Lahan</label>
                    <select name="lahan_id" id="lahan_id" class="form-control" required>
                        <option value="">-- Pilih Lahan --</option>
                        @foreach($lahans as $l)
                            <option value="{{ $l->id }}">{{ $l->nama_lahan }} - {{ $l->lokasi }}</option>
                        @endforeach
                    </select>
                    @error('lahan_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="gudang_id">Gudang Tujuan</label>
                    <select name="gudang_id" id="gudang_id" class="form-control" required>
                        <option value="">-- Pilih Gudang --</option>
                        @foreach($gudangTransit as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_gudang }}</option>
                        @endforeach
                    </select>
                    @error('gudang_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="Sawit" required>
                </div>
                <div class="form-group">
                    <label for="jumlah_kg">Jumlah (kg)</label>
                    <input type="number" name="jumlah_kg" id="jumlah_kg" class="form-control" step="0.01" min="0.01" required placeholder="Masukkan jumlah kg">
                    @error('jumlah_kg') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Opsional">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>

<!-- Today's history -->
<div class="card">
    <div class="card-header"><h3>📋 Riwayat Input Hari Ini</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Waktu</th><th>Barang</th><th>Lahan</th><th>Gudang</th><th>Jumlah</th></tr></thead>
            <tbody>
            @forelse($inputHariIni as $i)
                <tr>
                    <td>{{ $i->created_at->format('H:i') }}</td>
                    <td>{{ $i->nama_barang }}</td>
                    <td>{{ $i->lahan->nama_lahan }}</td>
                    <td>{{ $i->gudang->nama_gudang }}</td>
                    <td><strong>{{ number_format($i->jumlah_kg,0,',','.') }} kg</strong></td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:#999;padding:24px">Belum ada input hari ini. Mulai mencatat! 📝</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
