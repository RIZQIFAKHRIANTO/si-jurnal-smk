@extends('layouts.app')

@section('title', 'Jadwal Hari Ini')
@section('page_title', 'Jadwal Mengajar Hari Ini • ' . $hariIni)

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-calendar-alt mr-2"></i>Jadwal {{ $hariIni }}, {{ \Carbon\Carbon::today()->format('d/m/Y') }}</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Jam Ke</th>
                    <th>Waktu</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Status Jurnal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalHariIni as $jadwal)
                    <tr>
                        <td><b>{{ $jadwal->jam_ke }}</b></td>
                        <td>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                        <td><span class="badge badge-info">{{ $jadwal->kelas->nama }}</span></td>
                        <td>{{ $jadwal->mapel->nama_mapel }}</td>
                        <td>
                            @if(in_array($jadwal->id, $jurnalHariIni))
                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Sudah Diisi</span>
                            @else
                                <span class="badge badge-warning">Belum Diisi</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('guru.jurnal.create', $jadwal->id) }}" class="btn btn-sm btn-primary font-weight-bold">
                                <i class="fas fa-pen-alt mr-1"></i>Isi Jurnal
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada jadwal mengajar hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
