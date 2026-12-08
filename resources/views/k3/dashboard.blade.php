@extends('layouts.app')

@section('title', 'Dashboard Jurusan')
@section('page_title', 'Dashboard Jurusan ' . ($jurusan->nama ?? '-'))

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $totalKelas }}</h3><p>Rombel Kelas</p></div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('k3.walas') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>{{ $totalSiswa }}</h3><p>Siswa Jurusan</p></div>
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
            <a href="{{ route('k3.siswa') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $totalGuru }}</h3><p>Guru Pengampu</p></div>
            <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <a href="{{ route('k3.guru') }}" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner"><h3>{{ $jurnalTerbaru->count() }}</h3><p>Jurnal Terbaru</p></div>
            <div class="icon"><i class="fas fa-clipboard-check"></i></div>
            <a href="{{ route('k3.jurnal') }}" class="small-box-footer">Validasi <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-clipboard-list mr-2"></i>5 Jurnal Terbaru di Jurusan Ini</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr><th>Tanggal</th><th>Guru</th><th>Kelas</th><th>Mapel</th><th>Materi</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($jurnalTerbaru as $j)
                    <tr>
                        <td>{{ $j->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $j->guru->name }}</td>
                        <td><span class="badge badge-info">{{ $j->kelas->nama }}</span></td>
                        <td>{{ $j->mapel->nama_mapel }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($j->materi_pembelajaran, 50) }}</td>
                        <td>
                            @if($j->status_validasi === 'disetujui') <span class="badge badge-success">Disetujui</span>
                            @elseif($j->status_validasi === 'perbaikan') <span class="badge badge-warning">Perbaikan</span>
                            @else <span class="badge badge-secondary">Menunggu</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada jurnal di jurusan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
