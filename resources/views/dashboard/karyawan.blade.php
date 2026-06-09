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
        <div class="stat-value">{{ $inputHistory->count() }}</div>
        <div class="stat-label">Transaksi</div>
    </div>
</div>

<!-- Quick Input Form -->
<div class="card">
    <div class="card-header"><h3>⚡ Input Cepat Input Barang Transit</h3></div>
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
                    <div style="padding:8px 12px;background:#f7f7f7;border-radius:8px;border:1px solid var(--border)">{{ $gudangTransit->nama_gudang }}</div>
                    <input type="hidden" name="gudang_id" id="gudang_id" value="{{ $gudangTransit->id }}">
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
                    <input type="text" name="jumlah_kg" id="jumlah_kg" class="form-control format-number" autocomplete="off" inputmode="decimal" step="0.01" min="0.01" required placeholder="Masukkan jumlah kg">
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

<div class="card">
    <div class="card-header"><h3>⚙️ Input Produksi</h3></div>
    <div class="card-body">
        <form action="{{ route('produksi.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="pabrik_id">Pabrik</label>
                    <select name="pabrik_id" id="pabrik_id" class="form-control" required>
                        <option value="">-- Pilih Pabrik --</option>
                        @foreach($pabriks as $p)
                            <option value="{{ $p->id }}" {{ old('pabrik_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_pabrik }}</option>
                        @endforeach
                    </select>
                    @error('pabrik_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="gudang_jadi_id">Gudang Jadi</label>
                    <select name="gudang_jadi_id" id="gudang_jadi_id" class="form-control" required>
                        <option value="">-- Pilih Gudang Jadi --</option>
                        @foreach($gudangJadi as $g)
                            <option value="{{ $g->id }}" {{ old('gudang_jadi_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_gudang }}</option>
                        @endforeach
                    </select>
                    @error('gudang_jadi_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control" value="{{ old('nama_produk', 'Sawit') }}" required>
                    @error('nama_produk') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="jumlah_kg">Jumlah (kg)</label>
                    <input type="text" name="jumlah_kg" id="jumlah_kg" class="form-control format-number" autocomplete="off" inputmode="decimal" step="0.01" min="0.01" value="{{ old('jumlah_kg') }}" required>
                    @error('jumlah_kg') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="jumlah_box">Jumlah Box</label>
                    <input type="text" name="jumlah_box" id="jumlah_box" class="form-control format-number" autocomplete="off" inputmode="decimal" min="0" value="{{ old('jumlah_box', 0) }}" required>
                    @error('jumlah_box') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="tanggal_produksi">Tanggal Produksi</label>
                    <input type="date" name="tanggal_produksi" id="tanggal_produksi" class="form-control" value="{{ old('tanggal_produksi', date('Y-m-d')) }}" required>
                    @error('tanggal_produksi') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Produksi</button>
        </form>
    </div>
</div>

<!-- Input history with date filter -->
<div class="card">
    <div class="card-header"><h3>📋 Riwayat Input</h3></div>
    <div class="card-body" style="padding-bottom:0">
        <form class="filter-bar" method="GET" action="{{ route('dashboard') }}">
            <div class="form-group"><label>Dari Tanggal</label><input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}"></div>
            <div class="form-group"><label>Sampai</label><input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}"></div>
            <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button></div>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Waktu</th><th>Barang</th><th>Lahan</th><th>Gudang</th><th>Jumlah</th></tr></thead>
            <tbody>
            @forelse($inputHistory as $i)
                <tr>
                    <td>{{ $i->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $i->nama_barang }}</td>
                    <td>{{ $i->lahan->nama_lahan }}</td>
                    <td>{{ $i->gudang->nama_gudang }}</td>
                    <td><strong>{{ number_format($i->jumlah_kg,0,',','.') }} kg</strong></td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:#999;padding:24px">Belum ada input pada rentang waktu ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
