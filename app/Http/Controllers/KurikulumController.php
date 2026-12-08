<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Jurnal;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Jurusan;

class KurikulumController extends Controller
{
    // Dashboard Monitoring KBM Seluruh Sekolah
    public function dashboard()
    {
        $hariIni = now()->toDateString();

        $stats = [
            'total_jurnal'    => Jurnal::count(),
            'jurnal_hari_ini' => Jurnal::whereDate('tanggal', $hariIni)->count(),
            'total_guru'      => User::where('role', 'guru')->count(),
            'belum_validasi'  => Jurnal::where('status_validasi', 'menunggu')->count(),
            'total_kelas'     => Kelas::count(),
            'total_jurusan'   => Jurusan::count(),
        ];

        // Distribusi jurnal per jurusan (untuk progress kurikulum)
        $perJurusan = Jurusan::withCount(['kelas'])->get()->map(function ($j) {
            $j->jumlah_jurnal = Jurnal::whereHas('kelas', fn ($q) => $q->where('jurusan_id', $j->id))->count();
            return $j;
        });

        return view('kurikulum.dashboard', compact('stats', 'perJurusan'));
    }

    // Rekap Jam Mengajar Guru per Periode
    public function laporan(Request $request)
    {
        $dari   = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->endOfMonth()->toDateString());
        $jurusanId = $request->input('jurusan_id');

        // Hitung jumlah jurnal (pertemuan) per guru pada rentang tanggal
        $rekapGuru = Jurnal::select(
                'guru_id',
                DB::raw('COUNT(*) as jumlah_pertemuan'),
                DB::raw('COUNT(DISTINCT kelas_id) as jumlah_kelas'),
                DB::raw('COUNT(DISTINCT mapel_id) as jumlah_mapel')
            )
            ->with('guru.jurusan')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->when($jurusanId, function ($q) use ($jurusanId) {
                $q->whereHas('guru', fn ($g) => $g->where('jurusan_id', $jurusanId));
            })
            ->groupBy('guru_id')
            ->orderByDesc('jumlah_pertemuan')
            ->get();

        $jurusanList = Jurusan::orderBy('kode')->get();

        return view('kurikulum.laporan.index', compact('rekapGuru', 'jurusanList', 'dari', 'sampai', 'jurusanId'));
    }

    // Halaman Cetak Laporan (Print View, siap tanda tangan Kepsek)
    public function cetak(Request $request)
    {
        $dari   = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->endOfMonth()->toDateString());

        $detailJurnal = Jurnal::with(['guru', 'kelas', 'mapel'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')
            ->get();

        return view('kurikulum.laporan.cetak', compact('detailJurnal', 'dari', 'sampai'));
    }

    // Master Jadwal Pelajaran (CRUD sederhana untuk Kurikulum)
    public function jadwalIndex()
    {
        $jadwals = \App\Models\Jadwal::with(['guru', 'mapel', 'kelas.jurusan'])
            ->orderByRaw("FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat')")
            ->orderBy('jam_mulai')
            ->paginate(20);

        return view('kurikulum.jadwal.index', compact('jadwals'));
    }
}
