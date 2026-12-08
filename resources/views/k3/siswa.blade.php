@extends('layouts.app')

@section('title', 'Data Siswa Jurusan')
@section('page_title', 'Data Siswa Jurusan')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-user-graduate mr-2"></i>Daftar Siswa</h3>
        <form action="{{ route('k3.siswa') }}" method="GET" class="form-inline">
            <select name="kelas_id" class="form-control form-control-sm mr-2">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Tampilkan</button>
        </form>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr><th>NISN</th><th>NIS</th><th>Nama Siswa</th><th>L/P</th><th>Kelas</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($siswaList as $siswa)
                    <tr>
                        <td>{{ $siswa->nisn }}</td>
                        <td>{{ $siswa->nis }}</td>
                        <td><strong>{{ $siswa->nama }}</strong></td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td><span class="badge badge-info">{{ $siswa->kelas->nama }}</span></td>
                        <td><span class="badge {{ $siswa->status === 'aktif' ? 'badge-success' : 'badge-secondary' }}">{{ $siswa->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada siswa di jurusan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $siswaList->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
