@extends('layouts.app')

@section('title', 'Jurnal Mapel Masuk')
@section('page_title', 'Jurnal Mapel Masuk • ' . $kelas->nama)

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-book-open mr-2"></i>Daftar Jurnal di Kelas Binaan</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Guru & Mapel</th>
                    <th>Materi Pembelajaran</th>
                    <th>Presensi (H/S/I/A)</th>
                    <th>Status</th>
                    <th>Catatan Kejadian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurnals as $j)
                    <tr>
                        <td><b>{{ $j->tanggal->format('d/m/Y') }}</b><br><small class="text-muted">Jam ke-{{ $j->jam_ke }}</small></td>
                        <td><strong>{{ $j->guru->name }}</strong><br><small class="text-muted">{{ $j->mapel->nama_mapel }}</small></td>
                        <td>{{ \Illuminate\Support\Str::limit($j->materi_pembelajaran, 60) }}</td>
                        <td>
                            <span class="badge badge-success">H: {{ $j->presensis->where('status', 'H')->count() }}</span>
                            <span class="badge badge-info">S: {{ $j->presensis->where('status', 'S')->count() }}</span>
                            <span class="badge badge-warning">I: {{ $j->presensis->where('status', 'I')->count() }}</span>
                            <span class="badge badge-danger">A: {{ $j->presensis->where('status', 'A')->count() }}</span>
                        </td>
                        <td>
                            @if($j->status_validasi === 'disetujui') <span class="badge badge-success">Disetujui</span>
                            @elseif($j->status_validasi === 'perbaikan') <span class="badge badge-warning">Perbaikan</span>
                            @else <span class="badge badge-secondary">Menunggu</span> @endif
                        </td>
                        <td>{{ $j->catatan_kejadian ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada jurnal di kelas ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $jurnals->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
