@extends('layouts.app')

@section('title', 'Master Jadwal Pelajaran')
@section('page_title', 'Master Jadwal Pelajaran')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-table mr-2"></i>Daftar Jadwal KBM</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr><th>Hari</th><th>Jam Ke</th><th>Waktu</th><th>Guru</th><th>Mapel</th><th>Kelas</th><th>Tahun Ajaran</th><th>Semester</th></tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    <tr>
                        <td><b>{{ $jadwal->hari }}</b></td>
                        <td>{{ $jadwal->jam_ke }}</td>
                        <td>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                        <td>{{ $jadwal->guru->name }}</td>
                        <td>{{ $jadwal->mapel->nama_mapel }}</td>
                        <td><span class="badge badge-info">{{ $jadwal->kelas->nama }}</span></td>
                        <td>{{ $jadwal->tahun_ajaran }}</td>
                        <td>{{ ucfirst($jadwal->semester) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada jadwal pelajaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $jadwals->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
