<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Jurnal;

class KajurController extends Controller
{
    // Dashboard K3: Ringkasan Jurusan
    public function dashboard()
    {
        $jurusanId = Auth::user()->jurusan_id;
        $jurusan = Auth::user()->jurusan;

        $totalKelas = Kelas::where('jurusan_id', $jurusanId)->count();
        $totalSiswa = Siswa::whereHas('kelas', function($q) use ($jurusanId) {
            $q->where('jurusan_id', $jurusanId);
        })->count();

        $totalGuru = User::where('role', 'guru')
            ->where('jurusan_id', $jurusanId)
            ->count();

        // 5 Jurnal terbaru di kelas-kelas jurusan ini
        $jurnalTerbaru = Jurnal::with(['guru', 'kelas', 'mapel'])
            ->whereHas('kelas', function($q) use ($jurusanId) {
                $q->where('jurusan_id', $jurusanId);
            })
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('k3.dashboard', compact('jurusan', 'totalKelas', 'totalSiswa', 'totalGuru', 'jurnalTerbaru'));
    }

    // Daftar Guru Pengampu di Jurusan Ini
    public function guru()
    {
        $jurusanId = Auth::user()->jurusan_id;
        $guruList = User::with('jadwals.mapel')
            ->where('role', 'guru')
            ->where('jurusan_id', $jurusanId)
            ->get();

        return view('k3.guru', compact('guruList'));
    }

    // Daftar Wali Kelas & Rombel Jurusan Ini
    public function walas()
    {
        $jurusanId = Auth::user()->jurusan_id;
        $kelasList = Kelas::with(['walikelas', 'siswas'])
            ->where('jurusan_id', $jurusanId)
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        return view('k3.walas', compact('kelasList'));
    }

    // Monitoring Siswa per Kelas di Jurusan Ini
    public function siswa(Request $request)
    {
        $jurusanId = Auth::user()->jurusan_id;
        $kelasList = Kelas::where('jurusan_id', $jurusanId)->get();

        $query = Siswa::with('kelas')
            ->whereHas('kelas', function($q) use ($jurusanId) {
                $q->where('jurusan_id', $jurusanId);
            });

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $siswaList = $query->orderBy('nama')->paginate(20);

        return view('k3.siswa', compact('siswaList', 'kelasList'));
    }

    // Daftar Jurnal & Proses Validasi oleh K3
    public function jurnal(Request $request)
    {
        $jurusanId = Auth::user()->jurusan_id;

        $jurnals = Jurnal::with(['guru', 'kelas', 'mapel', 'presensis'])
            ->whereHas('kelas', function($q) use ($jurusanId) {
                $q->where('jurusan_id', $jurusanId);
            })
            ->when($request->status, function($q, $status) {
                $q->where('status_validasi', $status);
            })
            ->latest('tanggal')
            ->paginate(15);

        return view('k3.jurnal', compact('jurnals'));
    }

    // Aksi Validasi (Setujui / Beri Catatan Perbaikan)
    public function validasi(Request $request, Jurnal $jurnal)
    {
        $request->validate([
            'status_validasi'  => ['required', 'in:disetujui,perbaikan'],
            'catatan_validasi' => ['nullable', 'string'],
        ]);

        $jurnal->update([
            'status_validasi'  => $request->status_validasi,
            'catatan_validasi' => $request->catatan_validasi,
            'divalidasi_oleh'  => Auth::id(),
        ]);

        return back()->with('success', 'Status validasi jurnal berhasil diperbarui.');
    }
}
