@extends('layouts.app')

@section('title', 'Rekap & Cetak Laporan')
@section('page_title', 'Rekap Jam Mengajar Guru')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-file-invoice mr-2"></i>Rekap per Periode</h3>
        <a href="{{ route('kurikulum.laporan.cetak', ['dari' => $dari, 'sampai' => $sampai]) }}" target="_blank" class="btn btn-sm btn-success font-weight-bold">
            <i class="fas fa-print mr-1"></i>Cetak Laporan
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('kurikulum.laporan.index') }}" method="GET" class="form-inline mb-3">
            <label class="mr-2">Dari:</label>
            <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm mr-3">
            <label class="mr-2">Sampai:</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm mr-3">
            <select name="jurusan_id" class="form-control form-control-sm mr-3">
                <option value="">Semua Jurusan</option>
                @foreach($jurusanList as $jurusan)
                    <option value="{{ $jurusan->id }}" {{ $jurusanId == $jurusan->id ? 'selected' : '' }}>{{ $jurusan->kode }} — {{ $jurusan->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter mr-1"></i>Tampilkan</button>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="bg-light">
                    <tr><th>Guru Pengampu</th><th>Jurusan</th><th>Jumlah Pertemuan</th><th>Jumlah Kelas</th><th>Jumlah Mapel</th></tr>
                </thead>
                <tbody>
                    @forelse($rekapGuru as $r)
                        <tr>
                            <td><strong>{{ $r->guru->name }}</strong><br><small class="text-muted">{{ $r->guru->email }}</small></td>
                            <td>{{ $r->guru->jurusan->singkatan ?? '-' }}</td>
                            <td><b>{{ $r->jumlah_pertemuan }}</b></td>
                            <td>{{ $r->jumlah_kelas }}</td>
                            <td>{{ $r->jumlah_mapel }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada jurnal pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
