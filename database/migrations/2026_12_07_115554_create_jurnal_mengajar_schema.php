<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABEL JURUSAN (9 KONSENTRASI KEAHLIAN)
        Schema::create('jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique(); // PPLG, TJKT, DKV, dsb.
            $table->string('nama', 100);
            $table->string('singkatan', 30);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // 2. MODIFIKASI TABEL USERS (DENGAN ROLE & JURUSAN_ID)
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['kurikulum', 'k3', 'walikelas', 'guru'])->default('guru')->after('password');
            $table->string('nip', 30)->nullable()->after('email');
            $table->foreignId('jurusan_id')->nullable()->after('role')->constrained('jurusans')->nullOnDelete();
            $table->string('no_telp', 20)->nullable()->after('nip');
            $table->string('foto')->nullable()->after('no_telp');
        });

        // 3. TABEL KELAS / ROMBEL
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50); // Contoh: XI PPLG 1, X TJKT 2
            $table->enum('tingkat', ['X', 'XI', 'XII']);
            $table->foreignId('jurusan_id')->constrained('jurusans')->cascadeOnDelete();
            $table->foreignId('walikelas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 4. TABEL MATA PELAJARAN
        Schema::create('mapels', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mapel', 20)->unique();
            $table->string('nama_mapel', 100);
            $table->enum('kategori', ['umum', 'kejuruan'])->default('kejuruan');
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusans')->nullOnDelete();
            $table->timestamps();
        });

        // 5. TABEL SISWA
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nisn', 20)->unique();
            $table->string('nis', 20)->unique();
            $table->string('nama', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->enum('status', ['aktif', 'mutasi', 'lulus'])->default('aktif');
            $table->timestamps();
        });

        // 6. TABEL JADWAL MENGAJAR
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']);
            $table->string('jam_ke', 20); // Contoh: 1 - 3 atau 4 - 6
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mapels')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->string('tahun_ajaran', 20)->default('2026/2027');
            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->timestamps();
        });

        // 7. TABEL JURNAL MENGAJAR (TRANSAKSI HARIAN GURU)
        Schema::create('jurnals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwals')->nullOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mapels')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jam_ke', 20);
            $table->text('materi_pembelajaran');
            $table->text('tujuan_pembelajaran')->nullable();
            $table->text('kegiatan_pembelajaran')->nullable();
            $table->text('catatan_kejadian')->nullable(); // Siswa menonjol / indisipliner
            $table->string('foto_kegiatan')->nullable(); // Upload file bukti KBM
            $table->enum('status_validasi', ['menunggu', 'disetujui', 'perbaikan'])->default('menunggu');
            $table->foreignId('divalidasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan_validasi')->nullable();
            $table->timestamps();
        });

        // 8. TABEL PRESENSI SISWA TERINTEGRASI JURNAL
        Schema::create('presensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jurnal_id')->constrained('jurnals')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->enum('status', ['H', 'S', 'I', 'A'])->default('H'); // Hadir, Sakit, Izin, Alpa
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensis');
        Schema::dropIfExists('jurnals');
        Schema::dropIfExists('jadwals');
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('mapels');
        Schema::dropIfExists('kelas');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['jurusan_id']);
            $table->dropColumn(['role', 'nip', 'jurusan_id', 'no_telp', 'foto']);
        });
        Schema::dropIfExists('jurusans');
    }
};
