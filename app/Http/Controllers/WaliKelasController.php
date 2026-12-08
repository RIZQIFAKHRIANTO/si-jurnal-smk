<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Jurnal;
use App\Models\Presensi;

class WaliKelasController extends Controller
{
    // Ambil kelas binaan milik wali kelas yang sedang login
    private function kelasBinaan(): Kelas
    {
        $kelas = Kelas::with(['jurusan', 'siswas'])
            ->where('walikelas_id', Auth::id())
            ->first();

        abort_if(!$kelas, 403, 'Anda belum ditetapkan sebagai wali kelas pada rombel mana pun.');
        return $kelas;
    }

    // Dashboard Wali Kelas
    public function dashboard()
    {
        $kelas = $this->kelasBinaan();

        // Statistik presensi 30 hari terakhir khusus kelas ini
        $rekap = Presensi::select('status', DB::raw('COUNT(*) as jumlah'))
            ->whereHas('jurnal', function ($q) use ($kelas) {
                $q->where('kelas_id', $kelas->id);
            })
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $totalJurnal = Jurnal::where('kelas_id', $kelas->id)->count();

        // 5 jurnal terakhir di kelas ini
        $jurnalTerbaru = Jurnal::with(['guru', 'mapel'])
            ->where('kelas_id', $kelas->id)
            ->latest('tanggal')
            ->take(5)
            ->get();

        // Catatan kejadian khusus dari para guru
        $catatanKhusus = Jurnal::with(['guru', 'mapel'])
            ->where('kelas_id', $kelas->id)
            ->whereNotNull('catatan_kejadian')
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('walikelas.dashboard', compact('kelas', 'rekap', 'totalJurnal', 'jurnalTerbaru', 'catatanKhusus'));
    }

    // Rekap Absensi per Siswa (Bulan Berjalan / Filter Bulan)
    public function presensi(Request $request)
    {
        $kelas = $this->kelasBinaan();
        $bulan = $request->input('bulan', now()->format('Y-m'));
        [$tahun, $bln] = explode('-', $bulan);

        $siswaList = Siswa::where('kelas_id', $kelas->id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        // Hitung rekap per siswa dalam 1 bulan
        $rekapPerSiswa = Presensi::select(
                'siswa_id',
                'status',
                DB::raw('COUNT(*) as jumlah')
            )
            ->whereHas('jurnal', function ($q) use ($kelas, $tahun, $bln) {
                $q->where('kelas_id', $kelas->id)
                  ->whereYear('tanggal', $tahun)
                  ->whereMonth('tanggal', $bln);
            })
            ->groupBy('siswa_id', 'status')
            ->get()
            ->groupBy('siswa_id');

        return view('walikelas.presensi', compact('kelas', 'siswaList', 'rekapPerSiswa', 'bulan'));
    }

    // Daftar Jurnal Mapel yang Masuk ke Kelas Binaan
    public function jurnal(Request $request)
    {
        $kelas = $this->kelasBinaan();

        $jurnals = Jurnal::with(['guru', 'mapel', 'presensis'])
            ->where('kelas_id', $kelas->id)
            ->when($request->filled('bulan'), function ($q) use ($request) {
                [$th, $bl] = explode('-', $request->bulan);
                $q->whereYear('tanggal', $th)->whereMonth('tanggal', $bl);
            })
            ->latest('tanggal')
            ->paginate(15);

        return view('walikelas.jurnal', compact('kelas', 'jurnals'));
    }
}
