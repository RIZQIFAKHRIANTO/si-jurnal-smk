@extends('layouts.app')

@section('title', 'Wali Kelas & Rombel')
@section('page_title', 'Wali Kelas & Rombel Jurusan')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-user-tie mr-2"></i>Daftar Rombel Kelas</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr><th>Kelas</th><th>Tingkat</th><th>Wali Kelas</th><th>Jumlah Siswa</th></tr>
            </thead>
            <tbody>
                @forelse($kelasList as $kelas)
                    <tr>
                        <td><strong>{{ $kelas->nama }}</strong></td>
                        <td><span class="badge badge-info">{{ $kelas->tingkat }}</span></td>
                        <td>{{ $kelas->walikelas->name ?? '-' }}</td>
                        <td>{{ $kelas->siswas->count() }} siswa</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada kelas di jurusan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
