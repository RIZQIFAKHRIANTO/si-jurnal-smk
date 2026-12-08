<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Jadwal;
use App\Models\Jurnal;
use Carbon\Carbon;

class ReminderJurnalKosong extends Command
{
    protected $signature = 'jurnal:reminder';
    protected $description = 'Mendeteksi guru yang belum mengisi jurnal pada jadwal hari ini';

    public function handle(): void
    {
        $hariMap = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat'];
        $hariIni = $hariMap[Carbon::now()->format('l')] ?? null;

        if (!$hariIni) {
            $this->info('Hari ini bukan hari efektif KBM.');
            return;
        }

        $jadwals = Jadwal::with(['guru', 'kelas', 'mapel'])
            ->where('hari', $hariIni)
            ->where('jam_selesai', '<', Carbon::now()->format('H:i:s'))
            ->get();

        foreach ($jadwals as $jadwal) {
            $sudahIsi = Jurnal::where('jadwal_id', $jadwal->id)
                ->whereDate('tanggal', Carbon::today())
                ->exists();

            if (!$sudahIsi) {
                $this->warn("BELUM ISI: {$jadwal->guru->name} - {$jadwal->mapel->nama_mapel} ({$jadwal->kelas->nama})");
            }
        }

        $this->info('Pemeriksaan pengingat jurnal selesai.');
    }
}
