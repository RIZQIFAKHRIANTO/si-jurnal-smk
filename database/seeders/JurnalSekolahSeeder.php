<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Jurusan;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Jurnal;
use App\Models\Presensi;

class JurnalSekolahSeeder extends Seeder
{
    public function run(): void
    {
        // 1. INSERT 9 JURUSAN SMK
        $daftarJurusan = [
            ['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak dan GIM', 'singkatan' => 'PPLG'],
            ['kode' => 'TJKT', 'nama' => 'Teknik Jaringan Komputer dan Telekomunikasi', 'singkatan' => 'TJKT'],
            ['kode' => 'DKV',  'nama' => 'Desain Komunikasi Visual', 'singkatan' => 'DKV'],
            ['kode' => 'TO',   'nama' => 'Teknik Kendaraan Ringan Otomotif', 'singkatan' => 'TO'],
            ['kode' => 'TBSM', 'nama' => 'Teknik Bisnis Sepeda Motor', 'singkatan' => 'TBSM'],
            ['kode' => 'TITL', 'nama' => 'Teknik Instalasi Tenaga Listrik', 'singkatan' => 'TITL'],
            ['kode' => 'TP',   'nama' => 'Teknik Pemesinan', 'singkatan' => 'TP'],
            ['kode' => 'TFLM', 'nama' => 'Teknik Pengelasan dan Fabrikasi Logam', 'singkatan' => 'TFLM'],
            ['kode' => 'TKI',  'nama' => 'Teknik Kimia Industri', 'singkatan' => 'TKI'],
        ];

        $jurusanModels = [];
        foreach ($daftarJurusan as $j) {
            $jurusanModels[$j['kode']] = Jurusan::create($j);
        }

        $passwordDefault = Hash::make('password123');

        // 2. USER LEVEL: KURIKULUM (GLOBAL ADMIN)
        $kurikulum = User::create([
            'name' => 'Waka Kurikulum',
            'email' => 'kurikulum@smkn1bangil.sch.id',
            'password' => $passwordDefault,
            'role' => 'kurikulum',
            'nip' => '198001012005011001',
            'no_telp' => '081234567890',
        ]);

        // 3. USER LEVEL: 9 K3 / KAJUR (TERIKAT JURUSAN MASING-MASING)
        foreach ($daftarJurusan as $j) {
            User::create([
                'name' => 'Kajur ' . $j['kode'],
                'email' => 'kajur.' . strtolower($j['kode']) . '@smkn1bangil.sch.id',
                'password' => $passwordDefault,
                'role' => 'k3',
                'nip' => '1985' . rand(1000, 9999) . '201001' . rand(1, 2) . '00' . rand(1, 9),
                'jurusan_id' => $jurusanModels[$j['kode']]->id,
                'no_telp' => '0821' . rand(10000000, 99999999),
            ]);
        }

        // 4. USER LEVEL: WALI KELAS & GURU
        $walasPplg = User::create([
            'name' => 'Budi Santoso, S.Pd (Walas XI PPLG 1)',
            'email' => 'walas.pplg1@smkn1bangil.sch.id',
            'password' => $passwordDefault,
            'role' => 'walikelas',
            'nip' => '199002152019031008',
            'jurusan_id' => $jurusanModels['PPLG']->id,
        ]);

        $guruMapel = User::create([
            'name' => 'Moh. Shobirin, S.Kom',
            'email' => 'shobirin@smkn1bangil.sch.id',
            'password' => $passwordDefault,
            'role' => 'guru',
            'nip' => '199108102022211013',
            'jurusan_id' => $jurusanModels['PPLG']->id,
        ]);

        // 4b. TAMBAHAN: 2 guru kejuruan lain (agar jadwal TJKT & DKV punya guru sendiri)
        $guruTjkt = User::create([
            'name' => 'Siti Rahma, S.Kom',
            'email' => 'guru.tjkt@smkn1bangil.sch.id',
            'password' => $passwordDefault,
            'role' => 'guru',
            'nip' => '199205102022211014',
            'jurusan_id' => $jurusanModels['TJKT']->id,
        ]);

        $guruDkv = User::create([
            'name' => 'Andi Pratama, S.Ds',
            'email' => 'guru.dkv@smkn1bangil.sch.id',
            'password' => $passwordDefault,
            'role' => 'guru',
            'nip' => '199307152022211015',
            'jurusan_id' => $jurusanModels['DKV']->id,
        ]);

        // 5. KELAS SAMPLE
        $kelasXI_PPLG1 = Kelas::create([
            'nama' => 'XI PPLG 1',
            'tingkat' => 'XI',
            'jurusan_id' => $jurusanModels['PPLG']->id,
            'walikelas_id' => $walasPplg->id,
        ]);

        $kelasXI_TJKT1 = Kelas::create([
            'nama' => 'XI TJKT 1',
            'tingkat' => 'XI',
            'jurusan_id' => $jurusanModels['TJKT']->id,
        ]);

        // 5b. TAMBAHAN: 4 kelas lagi (total 6 kelas)
        $kelasX_PPLG1 = Kelas::create([
            'nama' => 'X PPLG 1', 'tingkat' => 'X',
            'jurusan_id' => $jurusanModels['PPLG']->id,
        ]);
        $kelasXII_TJKT1 = Kelas::create([
            'nama' => 'XII TJKT 1', 'tingkat' => 'XII',
            'jurusan_id' => $jurusanModels['TJKT']->id,
        ]);
        $kelasXI_DKV1 = Kelas::create([
            'nama' => 'XI DKV 1', 'tingkat' => 'XI',
            'jurusan_id' => $jurusanModels['DKV']->id,
        ]);
        $kelasX_TJKT1 = Kelas::create([
            'nama' => 'X TJKT 1', 'tingkat' => 'X',
            'jurusan_id' => $jurusanModels['TJKT']->id,
        ]);

        // 6. MATA PELAJARAN
        $mapelWeb = Mapel::create([
            'kode_mapel' => 'PPLG-01',
            'nama_mapel' => 'Pemrograman Web dan Perangkat Bergerak',
            'kategori' => 'kejuruan',
            'jurusan_id' => $jurusanModels['PPLG']->id,
        ]);

        // 6b. TAMBAHAN: 5 mapel lagi (total 6 mapel)
        $mapelBasisData = Mapel::create([
            'kode_mapel' => 'PPLG-02', 'nama_mapel' => 'Basis Data',
            'kategori' => 'kejuruan', 'jurusan_id' => $jurusanModels['PPLG']->id,
        ]);
        $mapelJaringan = Mapel::create([
            'kode_mapel' => 'TJKT-01', 'nama_mapel' => 'Jaringan Komputer dan Telekomunikasi Dasar',
            'kategori' => 'kejuruan', 'jurusan_id' => $jurusanModels['TJKT']->id,
        ]);
        $mapelDesain = Mapel::create([
            'kode_mapel' => 'DKV-01', 'nama_mapel' => 'Desain Grafis',
            'kategori' => 'kejuruan', 'jurusan_id' => $jurusanModels['DKV']->id,
        ]);
        $mapelOtomotif = Mapel::create([
            'kode_mapel' => 'TO-01', 'nama_mapel' => 'Teknik Kendaraan Ringan',
            'kategori' => 'kejuruan', 'jurusan_id' => $jurusanModels['TO']->id,
        ]);
        $mapelMatematika = Mapel::create([
            'kode_mapel' => 'MTK-01', 'nama_mapel' => 'Matematika',
            'kategori' => 'umum', 'jurusan_id' => null,
        ]);

        // 7. SISWA SAMPLE DI XI PPLG 1
        $daftarSiswa = [
            ['nisn' => '0061234561', 'nis' => '12001', 'nama' => 'Ahmad Rizky Pratama', 'jenis_kelamin' => 'L'],
            ['nisn' => '0061234562', 'nis' => '12002', 'nama' => 'Annisa Dwi Lestari', 'jenis_kelamin' => 'P'],
            ['nisn' => '0061234563', 'nis' => '12003', 'nama' => 'Bagas Arya Nugraha', 'jenis_kelamin' => 'L'],
            ['nisn' => '0061234564', 'nis' => '12004', 'nama' => 'Cantika Ayu Maharani', 'jenis_kelamin' => 'P'],
            ['nisn' => '0061234565', 'nis' => '12005', 'nama' => 'Dwi Cahyo Saputra', 'jenis_kelamin' => 'L'],
        ];

        $siswaPplg = [];
        foreach ($daftarSiswa as $s) {
            $siswaPplg[] = Siswa::create(array_merge($s, ['kelas_id' => $kelasXI_PPLG1->id]));
        }

        // 7b. TAMBAHAN: 5 siswa di XI TJKT 1 dan 3 siswa di XI DKV 1 (total 13 siswa)
        $siswaTjkt = [];
        foreach ([
            ['nisn' => '0061234571', 'nis' => '12101', 'nama' => 'Eko Prasetyo', 'jenis_kelamin' => 'L'],
            ['nisn' => '0061234572', 'nis' => '12102', 'nama' => 'Fitri Handayani', 'jenis_kelamin' => 'P'],
            ['nisn' => '0061234573', 'nis' => '12103', 'nama' => 'Galih Saputra', 'jenis_kelamin' => 'L'],
            ['nisn' => '0061234574', 'nis' => '12104', 'nama' => 'Hana Safitri', 'jenis_kelamin' => 'P'],
            ['nisn' => '0061234575', 'nis' => '12105', 'nama' => 'Irfan Maulana', 'jenis_kelamin' => 'L'],
        ] as $s) {
            $siswaTjkt[] = Siswa::create(array_merge($s, ['kelas_id' => $kelasXI_TJKT1->id]));
        }

        $siswaDkv = [];
        foreach ([
            ['nisn' => '0061234581', 'nis' => '12201', 'nama' => 'Kirana Putri', 'jenis_kelamin' => 'P'],
            ['nisn' => '0061234582', 'nis' => '12202', 'nama' => 'Lukman Hakim', 'jenis_kelamin' => 'L'],
            ['nisn' => '0061234583', 'nis' => '12203', 'nama' => 'Maya Anggraini', 'jenis_kelamin' => 'P'],
        ] as $s) {
            $siswaDkv[] = Siswa::create(array_merge($s, ['kelas_id' => $kelasXI_DKV1->id]));
        }

        // 8. JADWAL KBM SAMPLE
        $jadwal1 = Jadwal::create([
            'hari' => 'Senin',
            'jam_ke' => '1 - 4',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '10:00:00',
            'guru_id' => $guruMapel->id,
            'mapel_id' => $mapelWeb->id,
            'kelas_id' => $kelasXI_PPLG1->id,
            'tahun_ajaran' => '2026/2027',
            'semester' => 'ganjil',
        ]);

        // 8b. TAMBAHAN: 5 jadwal lagi (total 6 jadwal)
        $jadwal2 = Jadwal::create([
            'hari' => 'Selasa', 'jam_ke' => '1 - 3', 'jam_mulai' => '07:00:00', 'jam_selesai' => '09:15:00',
            'guru_id' => $guruMapel->id, 'mapel_id' => $mapelWeb->id, 'kelas_id' => $kelasXI_PPLG1->id,
            'tahun_ajaran' => '2026/2027', 'semester' => 'ganjil',
        ]);
        $jadwal3 = Jadwal::create([
            'hari' => 'Rabu', 'jam_ke' => '5 - 7', 'jam_mulai' => '10:15:00', 'jam_selesai' => '12:30:00',
            'guru_id' => $guruMapel->id, 'mapel_id' => $mapelBasisData->id, 'kelas_id' => $kelasXI_PPLG1->id,
            'tahun_ajaran' => '2026/2027', 'semester' => 'ganjil',
        ]);
        $jadwal4 = Jadwal::create([
            'hari' => 'Senin', 'jam_ke' => '5 - 7', 'jam_mulai' => '10:15:00', 'jam_selesai' => '12:30:00',
            'guru_id' => $guruTjkt->id, 'mapel_id' => $mapelJaringan->id, 'kelas_id' => $kelasXI_TJKT1->id,
            'tahun_ajaran' => '2026/2027', 'semester' => 'ganjil',
        ]);
        $jadwal5 = Jadwal::create([
            'hari' => 'Kamis', 'jam_ke' => '1 - 4', 'jam_mulai' => '07:00:00', 'jam_selesai' => '10:00:00',
            'guru_id' => $guruDkv->id, 'mapel_id' => $mapelDesain->id, 'kelas_id' => $kelasXI_DKV1->id,
            'tahun_ajaran' => '2026/2027', 'semester' => 'ganjil',
        ]);
        $jadwal6 = Jadwal::create([
            'hari' => 'Jumat', 'jam_ke' => '1 - 2', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:30:00',
            'guru_id' => $guruMapel->id, 'mapel_id' => $mapelMatematika->id, 'kelas_id' => $kelasXI_PPLG1->id,
            'tahun_ajaran' => '2026/2027', 'semester' => 'ganjil',
        ]);

        // 9. TAMBAHAN (tidak ada di modul): 5 JURNAL MENGAJAR
        // Tanggal dipilih sesuai hari jadwalnya: Senin 2026-12-07, Selasa 2026-12-01,
        // Rabu 2026-12-02, Kamis 2026-12-03.
        $jurnal1 = Jurnal::create([
            'guru_id' => $guruMapel->id, 'jadwal_id' => $jadwal1->id,
            'kelas_id' => $kelasXI_PPLG1->id, 'mapel_id' => $mapelWeb->id,
            'tanggal' => '2026-12-07', 'jam_ke' => '1 - 4',
            'materi_pembelajaran' => 'Implementasi Routing & Middleware Laravel',
            'tujuan_pembelajaran' => 'Peserta didik mampu memahami dan membuat proteksi rute.',
            'kegiatan_pembelajaran' => 'Praktikum lab, diskusi kelompok, demonstrasi kode.',
            'status_validasi' => 'disetujui', 'divalidasi_oleh' => $kurikulum->id,
            'catatan_validasi' => 'Materi sesuai RPP.',
        ]);
        $jurnal2 = Jurnal::create([
            'guru_id' => $guruMapel->id, 'jadwal_id' => $jadwal2->id,
            'kelas_id' => $kelasXI_PPLG1->id, 'mapel_id' => $mapelWeb->id,
            'tanggal' => '2026-12-01', 'jam_ke' => '1 - 3',
            'materi_pembelajaran' => 'Membuat CRUD dengan Eloquent',
            'tujuan_pembelajaran' => 'Peserta didik mampu membuat operasi tambah, baca, ubah, dan hapus data.',
            'kegiatan_pembelajaran' => 'Praktikum membuat CRUD data siswa.',
            'status_validasi' => 'menunggu',
        ]);
        $jurnal3 = Jurnal::create([
            'guru_id' => $guruMapel->id, 'jadwal_id' => $jadwal3->id,
            'kelas_id' => $kelasXI_PPLG1->id, 'mapel_id' => $mapelBasisData->id,
            'tanggal' => '2026-12-02', 'jam_ke' => '5 - 7',
            'materi_pembelajaran' => 'Relasi Antar Tabel MySQL',
            'tujuan_pembelajaran' => 'Peserta didik mampu menjelaskan relasi one-to-many dan foreign key.',
            'kegiatan_pembelajaran' => 'Diskusi ERD dan praktik membuat foreign key.',
            'status_validasi' => 'disetujui', 'divalidasi_oleh' => $kurikulum->id,
            'catatan_validasi' => 'Sudah sesuai.',
        ]);
        $jurnal4 = Jurnal::create([
            'guru_id' => $guruTjkt->id, 'jadwal_id' => $jadwal4->id,
            'kelas_id' => $kelasXI_TJKT1->id, 'mapel_id' => $mapelJaringan->id,
            'tanggal' => '2026-12-07', 'jam_ke' => '5 - 7',
            'materi_pembelajaran' => 'Konfigurasi Jaringan LAN',
            'tujuan_pembelajaran' => 'Peserta didik mampu mengonfigurasi alamat IP dan menguji koneksi antar komputer.',
            'kegiatan_pembelajaran' => 'Praktik crimping kabel dan pengaturan IP.',
            'catatan_kejadian' => 'Satu siswa menonjol saat praktik crimping kabel.',
            'status_validasi' => 'menunggu',
        ]);
        $jurnal5 = Jurnal::create([
            'guru_id' => $guruDkv->id, 'jadwal_id' => $jadwal5->id,
            'kelas_id' => $kelasXI_DKV1->id, 'mapel_id' => $mapelDesain->id,
            'tanggal' => '2026-12-03', 'jam_ke' => '1 - 4',
            'materi_pembelajaran' => 'Prinsip Desain Grafis',
            'tujuan_pembelajaran' => 'Peserta didik mampu menerapkan prinsip keseimbangan dan kontras pada desain.',
            'kegiatan_pembelajaran' => 'Membuat poster sederhana dengan aplikasi desain.',
            'status_validasi' => 'menunggu',
        ]);

        // 10. TAMBAHAN (tidak ada di modul): PRESENSI untuk tiap jurnal,
        // satu baris per siswa aktif di kelas jurnal tersebut (total 23 baris)
        $isiPresensi = function ($jurnal, $daftarSiswa, $pengecualian = []) {
            foreach ($daftarSiswa as $i => $siswa) {
                $status = $pengecualian[$i] ?? 'H';
                Presensi::create([
                    'jurnal_id' => $jurnal->id,
                    'siswa_id' => $siswa->id,
                    'status' => $status[0],
                    'keterangan' => $status[1] ?? null,
                ]);
            }
        };
        $isiPresensi($jurnal1, $siswaPplg, [1 => ['S', 'Sakit, surat dokter']]);
        $isiPresensi($jurnal2, $siswaPplg, [3 => ['A', null]]);
        $isiPresensi($jurnal3, $siswaPplg);
        $isiPresensi($jurnal4, $siswaTjkt, [0 => ['I', 'Izin keluarga']]);
        $isiPresensi($jurnal5, $siswaDkv);
    }
}
