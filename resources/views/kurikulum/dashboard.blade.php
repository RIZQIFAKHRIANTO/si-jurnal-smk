@extends('layouts.app')

@section('title', 'Monitoring KBM Sekolah')
@section('page_title', 'Monitoring KBM Seluruh Sekolah')

@section('content')
<div class="row">
    <div class="col-lg-2 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $stats['total_jurnal'] }}</h3><p>Total Jurnal</p></div>
            <div class="icon"><i class="fas fa-book"></i></div>
            <a href="{{ route('kurikulum.laporan.index') }}" class="small-box-footer">Rekap <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>{{ $stats['jurnal_hari_ini'] }}</h3><p>Jurnal Hari Ini</p></div>
            <div class="icon"><i class="fas fa-calendar-day"></i></div>
            <a href="{{ route('kurikulum.laporan.index') }}" class="small-box-footer">Rekap <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $stats['total_guru'] }}</h3><p>Guru</p></div>
            <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <a href="{{ route('kurikulum.jadwal.index') }}" class="small-box-footer">Jadwal <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ $stats['belum_validasi'] }}</h3><p>Belum Validasi</p></div>
            <div class="icon"><i class="fas fa-clock"></i></div>
            <a href="{{ route('kurikulum.laporan.index') }}" class="small-box-footer">Rekap <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-primary">
            <div class="inner"><h3>{{ $stats['total_kelas'] }}</h3><p>Kelas</p></div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('kurikulum.jadwal.index') }}" class="small-box-footer">Jadwal <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-6">
        <div class="small-box bg-secondary">
            <div class="inner"><h3>{{ $stats['total_jurusan'] }}</h3><p>Jurusan</p></div>
            <div class="icon"><i class="fas fa-graduation-cap"></i></div>
            <a href="{{ route('kurikulum.laporan.index') }}" class="small-box-footer">Rekap <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-chart-line mr-2"></i>Keterlaksanaan KBM per Jurusan</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr><th>Kode</th><th>Jurusan</th><th>Jumlah Kelas</th><th>Jumlah Jurnal</th></tr>
            </thead>
            <tbody>
                @foreach($perJurusan as $j)
                    <tr>
                        <td><span class="badge badge-info">{{ $j->kode }}</span></td>
                        <td>{{ $j->nama }}</td>
                        <td>{{ $j->kelas_count }}</td>
                        <td><b>{{ $j->jumlah_jurnal }}</b></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
