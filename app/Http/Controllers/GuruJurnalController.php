<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Jadwal;
use App\Models\Jurnal;
use App\Models\Presensi;
use Carbon\Carbon;

class GuruJurnalController extends Controller
{
    // Dashboard Guru: Menampilkan Jadwal Hari Ini & Status Pengisian Jurnal
    public function dashboard()
    {
        $guruId = Auth::id();
        $hariIndonesia = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
        ];
        $hariIni = $hariIndonesia[Carbon::now()->format('l')] ?? 'Senin';
        $tanggalHariIni = Carbon::today()->toDateString();

        // Ambil jadwal guru untuk hari aktif ini
        $jadwalHariIni = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $guruId)
            ->where('hari', $hariIni)
            ->get();

        // Riwayat jurnal hari ini yang telah diisi
        $jurnalHariIni = Jurnal::where('guru_id', $guruId)
            ->whereDate('tanggal', $tanggalHariIni)
            ->pluck('jadwal_id')
            ->toArray();

        return view('guru.dashboard', compact('jadwalHariIni', 'hariIni', 'jurnalHariIni'));
    }

    // Tampilkan Form Input Jurnal Berdasarkan Jadwal Terpilih
    public function create(Request $request, Jadwal $jadwal)
    {
        // Pastikan jadwal milik guru yang bersangkutan
        if ($jadwal->guru_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengisi jurnal untuk jadwal ini.');
        }

        // Ambil data siswa di rombel kelas tersebut yang berstatus aktif
        $siswaList = $jadwal->kelas->siswas()->where('status', 'aktif')->orderBy('nama')->get();

        return view('guru.jurnal.create', compact('jadwal', 'siswaList'));
    }

    // Simpan Jurnal & Presensi Siswa ke Database (Atomic Transaction)
    public function store(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'tanggal'              => ['required', 'date'],
            'jam_ke'               => ['required', 'string'],
            'materi_pembelajaran'  => ['required', 'string', 'min:5'],
            'tujuan_pembelajaran'  => ['nullable', 'string'],
            'kegiatan_pembelajaran'=> ['nullable', 'string'],
            'catatan_kejadian'     => ['nullable', 'string'],
            'foto_kegiatan'        => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // Maks 2MB
            'presensi'             => ['required', 'array'],
            'presensi.*'           => ['required', 'in:H,S,I,A'],
        ]);

        DB::beginTransaction();
        try {
            // Upload Foto Dokumentasi jika ada
            $fotoPath = null;
            if ($request->hasFile('foto_kegiatan')) {
                $fotoPath = $request->file('foto_kegiatan')->store('jurnal-foto', 'public');
            }

            // 1. Simpan Data Header Jurnal
            $jurnal = Jurnal::create([
                'guru_id'              => Auth::id(),
                'jadwal_id'            => $jadwal->id,
                'kelas_id'             => $jadwal->kelas_id,
                'mapel_id'             => $jadwal->mapel_id,
                'tanggal'              => $request->tanggal,
                'jam_ke'               => $request->jam_ke,
                'materi_pembelajaran'  => $request->materi_pembelajaran,
                'tujuan_pembelajaran'  => $request->tujuan_pembelajaran,
                'kegiatan_pembelajaran'=> $request->kegiatan_pembelajaran,
                'catatan_kejadian'     => $request->catatan_kejadian,
                'foto_kegiatan'        => $fotoPath,
                'status_validasi'      => 'menunggu',
            ]);

            // 2. Simpan Presensi Setiap Siswa
            foreach ($request->presensi as $siswaId => $status) {
                Presensi::create([
                    'jurnal_id'  => $jurnal->id,
                    'siswa_id'   => $siswaId,
                    'status'     => $status,
                    'keterangan' => $request->keterangan[$siswaId] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('guru.dashboard')
                ->with('success', 'Jurnal mengajar dan presensi kelas ' . $jadwal->kelas->nama . ' berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan jurnal: ' . $e->getMessage());
        }
    }

    // Riwayat Pengisian Jurnal Guru
    public function riwayat()
    {
        $riwayatJurnal = Jurnal::with(['kelas', 'mapel', 'presensis'])
            ->where('guru_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('guru.jurnal.riwayat', compact('riwayatJurnal'));
    }
}
