@extends('layouts.app')

@section('title', 'Guru Pengampu')
@section('page_title', 'Guru Pengampu Jurusan')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-chalkboard-teacher mr-2"></i>Daftar Guru Jurusan</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr><th>Nama Guru</th><th>NIP</th><th>Email</th><th>No. Telp</th><th>Jadwal Mengajar</th></tr>
            </thead>
            <tbody>
                @forelse($guruList as $guru)
                    <tr>
                        <td><strong>{{ $guru->name }}</strong></td>
                        <td>{{ $guru->nip ?? '-' }}</td>
                        <td>{{ $guru->email }}</td>
                        <td>{{ $guru->no_telp ?? '-' }}</td>
                        <td>
                            @forelse($guru->jadwals as $jadwal)
                                <span class="badge badge-info">{{ $jadwal->hari }} {{ $jadwal->jam_ke }} • {{ $jadwal->mapel->nama_mapel ?? '-' }}</span>
                            @empty
                                <span class="text-muted">Belum ada jadwal</span>
                            @endforelse
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada guru di jurusan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
