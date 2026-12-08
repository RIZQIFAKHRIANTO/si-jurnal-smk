@extends('layouts.app')

@section('title', 'Isi Jurnal Mengajar')
@section('page_title', 'Form Jurnal Mengajar & Presensi Kelas')

@section('content')
<form action="{{ route('guru.jurnal.store', $jadwal->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">

        {{-- KOLOM KIRI: FORM MATERI & FOTO --}}
        <div class="col-md-6">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-book mr-2"></i>Informasi Pembelajaran</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info py-2">
                        <b>Kelas:</b> {{ $jadwal->kelas->nama }} &bull;
                        <b>Mapel:</b> {{ $jadwal->mapel->nama_mapel }} &bull;
                        <b>Waktu:</b> {{ $jadwal->hari }}, Jam {{ $jadwal->jam_ke }}
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Tanggal Pelaksanaan:</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Jam Ke:</label>
                            <input type="text" name="jam_ke" class="form-control" value="{{ $jadwal->jam_ke }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Materi / Topik Pembelajaran: <span class="text-danger">*</span></label>
                        <input type="text" name="materi_pembelajaran" class="form-control" placeholder="Contoh: Implementasi Routing & Middleware Laravel" required>
                    </div>

                    <div class="form-group">
                        <label>Tujuan Pembelajaran (TP) / Capaian:</label>
                        <textarea name="tujuan_pembelajaran" class="form-control" rows="2" placeholder="Peserta didik mampu memahami dan membuat proteksi rute..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Ringkasan Kegiatan Belajar (Aktivitas):</label>
                        <textarea name="kegiatan_pembelajaran" class="form-control" rows="3" placeholder="Praktikum lab, diskusi kelompok, demonstrasi kode..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Catatan Kejadian Khusus / Siswa Menonjol:</label>
                        <textarea name="catatan_kejadian" class="form-control" rows="2" placeholder="Siswa A proaktif membantu rekan kelompok / Siswa B terlambat..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Unggah Foto Dokumentasi KBM (Opsional):</label>
                        <input type="file" name="foto_kegiatan" class="form-control-file" accept="image/*">
                        <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: LEMBAR PRESENSI SISWA --}}
        <div class="col-md-6">
            <div class="card card-success card-outline">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-user-check mr-2"></i>Presensi Siswa ({{ $siswaList->count() }} Anak)</h3>
                </div>
                <div class="card-body p-0 table-responsive" style="max-height: 520px;">
                    <table class="table table-sm table-striped table-hover mb-0">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th style="width: 35px;">No</th>
                                <th>Nama Siswa</th>
                                <th style="width: 170px;" class="text-center">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswaList as $idx => $siswa)
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td>
                                        <strong>{{ $siswa->nama }}</strong><br>
                                        <small class="text-muted">NIS: {{ $siswa->nis }} ({{ $siswa->jenis_kelamin }})</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn btn-xs btn-outline-success active" title="Hadir">
                                                <input type="radio" name="presensi[{{ $siswa->id }}]" value="H" checked> H
                                            </label>
                                            <label class="btn btn-xs btn-outline-info" title="Sakit">
                                                <input type="radio" name="presensi[{{ $siswa->id }}]" value="S"> S
                                            </label>
                                            <label class="btn btn-xs btn-outline-warning" title="Izin">
                                                <input type="radio" name="presensi[{{ $siswa->id }}]" value="I"> I
                                            </label>
                                            <label class="btn btn-xs btn-outline-danger" title="Alpa">
                                                <input type="radio" name="presensi[{{ $siswa->id }}]" value="A"> A
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Belum ada siswa di kelas ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-top text-right">
                    <a href="{{ route('guru.dashboard') }}" class="btn btn-secondary mr-2">Batal</a>
                    <button type="submit" class="btn btn-success font-weight-bold px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Jurnal & Presensi
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>
@endsection
