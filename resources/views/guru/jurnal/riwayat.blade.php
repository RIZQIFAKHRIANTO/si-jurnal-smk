@extends('layouts.app')

@section('title', 'Riwayat KBM Saya')
@section('page_title', 'Riwayat Jurnal Mengajar Saya')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-history mr-2"></i>Daftar Jurnal yang Pernah Diisi</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Materi Pembelajaran</th>
                    <th>Presensi (H/S/I/A)</th>
                    <th>Status Validasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatJurnal as $j)
                    <tr>
                        <td><b>{{ $j->tanggal->format('d/m/Y') }}</b><br><small class="text-muted">Jam ke-{{ $j->jam_ke }}</small></td>
                        <td><span class="badge badge-info">{{ $j->kelas->nama }}</span></td>
                        <td>{{ $j->mapel->nama_mapel }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($j->materi_pembelajaran, 60) }}</td>
                        <td>
                            <span class="badge badge-success">H: {{ $j->presensis->where('status', 'H')->count() }}</span>
                            <span class="badge badge-info">S: {{ $j->presensis->where('status', 'S')->count() }}</span>
                            <span class="badge badge-warning">I: {{ $j->presensis->where('status', 'I')->count() }}</span>
                            <span class="badge badge-danger">A: {{ $j->presensis->where('status', 'A')->count() }}</span>
                        </td>
                        <td>
                            @if($j->status_validasi === 'disetujui')
                                <span class="badge badge-success">Disetujui</span>
                            @elseif($j->status_validasi === 'perbaikan')
                                <span class="badge badge-warning">Perbaikan</span>
                            @else
                                <span class="badge badge-secondary">Menunggu</span>
                            @endif
                            @if($j->catatan_validasi)
                                <br><small class="text-muted">{{ $j->catatan_validasi }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada jurnal yang diisi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $riwayatJurnal->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
