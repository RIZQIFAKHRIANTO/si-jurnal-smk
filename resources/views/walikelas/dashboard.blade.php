@extends('layouts.app')

@section('title', 'Pantau Kelas Binaan')
@section('page_title', 'Kelas Binaan • ' . $kelas->nama)

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $kelas->siswas->count() }}</h3><p>Siswa Kelas</p></div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('walikelas.presensi') }}" class="small-box-footer">Rekap <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>{{ $totalJurnal }}</h3><p>Jurnal Masuk</p></div>
            <div class="icon"><i class="fas fa-book-open"></i></div>
            <a href="{{ route('walikelas.jurnal') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $rekap['H'] ?? 0 }}</h3><p>Hadir (30 hari)</p></div>
            <div class="icon"><i class="fas fa-user-check"></i></div>
            <a href="{{ route('walikelas.presensi') }}" class="small-box-footer">Rekap <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ $rekap['A'] ?? 0 }}</h3><p>Alpa (30 hari)</p></div>
            <div class="icon"><i class="fas fa-user-times"></i></div>
            <a href="{{ route('walikelas.presensi') }}" class="small-box-footer">Rekap <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-book-open mr-2"></i>5 Jurnal Terakhir di Kelas Ini</h3>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="bg-light">
                        <tr><th>Tanggal</th><th>Guru</th><th>Mapel</th><th>Materi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($jurnalTerbaru as $j)
                            <tr>
                                <td>{{ $j->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $j->guru->name }}</td>
                                <td>{{ $j->mapel->nama_mapel }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($j->materi_pembelajaran, 45) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada jurnal di kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-exclamation-circle mr-2"></i>Catatan Kejadian Khusus</h3>
            </div>
            <div class="card-body">
                @forelse($catatanKhusus as $j)
                    <div class="mb-3 pb-2 border-bottom">
                        <b>{{ $j->tanggal->format('d/m/Y') }} • {{ $j->guru->name }} ({{ $j->mapel->nama_mapel }})</b>
                        <p class="mb-0 text-muted">{{ $j->catatan_kejadian }}</p>
                    </div>
                @empty
                    <p class="text-muted mb-0">Tidak ada catatan kejadian khusus.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
