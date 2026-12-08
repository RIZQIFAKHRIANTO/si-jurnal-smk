@extends('layouts.app')

@section('title', 'Rekap Presensi Kelas')
@section('page_title', 'Rekap Presensi Siswa • ' . $kelas->nama)

@section('content')
<div class="card card-outline card-success">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-user-check mr-2"></i>Absensi Kelas Binaan</h3>
        <form action="{{ route('walikelas.presensi') }}" method="GET" class="form-inline">
            <input type="month" name="bulan" value="{{ $bulan }}" class="form-control form-control-sm mr-2">
            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter mr-1"></i>Tampilkan</button>
        </form>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-bordered table-striped table-sm mb-0 text-center">
            <thead class="bg-light">
                <tr>
                    <th style="width: 35px;">No</th>
                    <th class="text-left">Nama Siswa / NIS</th>
                    <th class="text-success">Hadir (H)</th>
                    <th class="text-info">Sakit (S)</th>
                    <th class="text-warning">Izin (I)</th>
                    <th class="text-danger">Alpa (A)</th>
                    <th>Total Pertemuan</th>
                    <th>Persentase Hadir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswaList as $i => $siswa)
                    @php
                        $rekap = $rekapPerSiswa->get($siswa->id, collect());
                        $h  = optional($rekap->firstWhere('status', 'H'))->jumlah ?? 0;
                        $s  = optional($rekap->firstWhere('status', 'S'))->jumlah ?? 0;
                        $i2 = optional($rekap->firstWhere('status', 'I'))->jumlah ?? 0;
                        $a  = optional($rekap->firstWhere('status', 'A'))->jumlah ?? 0;
                        $total = $h + $s + $i2 + $a;
                        $persen = $total > 0 ? round(($h / $total) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-left">
                            <strong>{{ $siswa->nama }}</strong><br>
                            <small class="text-muted">NIS: {{ $siswa->nis }}</small>
                        </td>
                        <td><b>{{ $h }}</b></td>
                        <td>{{ $s }}</td>
                        <td>{{ $i2 }}</td>
                        <td><span class="{{ $a > 0 ? 'text-danger font-weight-bold' : '' }}">{{ $a }}</span></td>
                        <td>{{ $total }}</td>
                        <td>
                            <span class="badge {{ $persen >= 90 ? 'badge-success' : ($persen >= 75 ? 'badge-warning' : 'badge-danger') }}">
                                {{ $persen }}%
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white small text-muted">
        <i class="fas fa-info-circle mr-1"></i>
        Data absensi ditarik otomatis dari jurnal mengajar guru mata pelajaran yang masuk ke kelas {{ $kelas->nama }}.
    </div>
</div>
@endsection
