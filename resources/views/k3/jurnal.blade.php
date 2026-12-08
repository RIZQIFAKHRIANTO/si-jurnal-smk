@extends('layouts.app')

@section('title', 'Validasi Jurnal KBM')
@section('page_title', 'Validasi Jurnal Guru Jurusan ' . Auth::user()->jurusan->singkatan)

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-clipboard-check mr-2"></i>Daftar Agenda Mengajar Masuk</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Tanggal & Jam</th>
                    <th>Guru & Mapel</th>
                    <th>Kelas</th>
                    <th>Materi Pembelajaran</th>
                    <th>Presensi (H/S/I/A)</th>
                    <th>Status</th>
                    <th style="width: 140px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurnals as $j)
                    <tr>
                        <td>
                            <b>{{ $j->tanggal->format('d/m/Y') }}</b><br>
                            <small class="text-muted">Jam ke-{{ $j->jam_ke }}</small>
                        </td>
                        <td>
                            <strong>{{ $j->guru->name }}</strong><br>
                            <small class="text-muted">{{ $j->mapel->nama_mapel }}</small>
                        </td>
                        <td><span class="badge badge-info">{{ $j->kelas->nama }}</span></td>
                        <td>
                            {{ Str::limit($j->materi_pembelajaran, 50) }}
                            @if($j->foto_kegiatan)
                                <br><a href="{{ asset('storage/' . $j->foto_kegiatan) }}" target="_blank" class="badge badge-secondary"><i class="fas fa-image mr-1"></i>Lihat Foto</a>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-success" title="Hadir">H: {{ $j->presensis->where('status', 'H')->count() }}</span>
                            <span class="badge badge-info" title="Sakit">S: {{ $j->presensis->where('status', 'S')->count() }}</span>
                            <span class="badge badge-warning" title="Izin">I: {{ $j->presensis->where('status', 'I')->count() }}</span>
                            <span class="badge badge-danger" title="Alpa">A: {{ $j->presensis->where('status', 'A')->count() }}</span>
                        </td>
                        <td>
                            @if($j->status_validasi === 'disetujui')
                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Disetujui</span>
                            @elseif($j->status_validasi === 'perbaikan')
                                <span class="badge badge-warning"><i class="fas fa-exclamation mr-1"></i>Perbaikan</span>
                            @else
                                <span class="badge badge-secondary">Menunggu</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-xs btn-primary font-weight-bold" data-toggle="modal" data-target="#modalValidasi{{ $j->id }}">
                                <i class="fas fa-pencil-alt mr-1"></i>Validasi
                            </button>
                        </td>
                    </tr>

                    {{-- MODAL VALIDASI JURNAL --}}
                    <div class="modal fade" id="modalValidasi{{ $j->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('k3.validasi', $j->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title font-weight-bold">Validasi Jurnal Guru</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">×</button>
                                    </div>
                                    <div class="modal-body text-left">
                                        <p><strong>Guru:</strong> {{ $j->guru->name }}<br>
                                        <strong>Materi:</strong> {{ $j->materi_pembelajaran }}</p>

                                        <div class="form-group">
                                            <label>Status Persetujuan:</label>
                                            <select name="status_validasi" class="form-control" required>
                                                <option value="disetujui" {{ $j->status_validasi === 'disetujui' ? 'selected' : '' }}>Setujui (Valid)</option>
                                                <option value="perbaikan" {{ $j->status_validasi === 'perbaikan' ? 'selected' : '' }}>Minta Perbaikan</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Catatan / Feedback untuk Guru:</label>
                                            <textarea name="catatan_validasi" class="form-control" rows="3" placeholder="Tuliskan masukan atau catatan K3...">{{ $j->catatan_validasi }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada jurnal mengajar yang masuk pada jurusan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $jurnals->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
