<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Jurnal Mengajar</title>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #111; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h3 { margin: 0; font-size: 13px; text-transform: uppercase; }
        .kop h2 { margin: 2px 0; font-size: 17px; }
        .kop p { margin: 2px 0; font-size: 10px; }
        h1.judul { text-align: center; font-size: 13px; text-transform: uppercase; margin: 12px 0 4px; }
        .periode { text-align: center; font-size: 11px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { border: 1px solid #333; padding: 5px 6px; vertical-align: top; }
        th { background: #e5e7eb; text-align: center; }
        .ttd { margin-top: 30px; display: flex; justify-content: space-between; page-break-inside: avoid; }
        .ttd div { width: 260px; text-align: center; }
        .ttd .space { height: 55px; }
        .ttd b { text-decoration: underline; }
        .no-print { margin-bottom: 12px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ route('kurikulum.laporan.index') }}">&larr; Kembali</a>
    </div>

    <div class="kop">
        <h3>Pemerintah Provinsi Jawa Timur — Dinas Pendidikan</h3>
        <h2>SMK NEGERI 1 BANGIL</h2>
        <p>Jl. Raya Bangil – Sukorejo KM 3, Bangil, Kab. Pasuruan, Jawa Timur</p>
    </div>

    <h1 class="judul">Laporan Rekapitulasi Jurnal Mengajar Guru</h1>
    <div class="periode">
        Periode: {{ \Carbon\Carbon::parse($dari)->format('d F Y') }} s.d. {{ \Carbon\Carbon::parse($sampai)->format('d F Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 70px;">Tanggal</th>
                <th>Guru Pengampu</th>
                <th>Mata Pelajaran</th>
                <th style="width: 70px;">Kelas</th>
                <th style="width: 50px;">Jam Ke</th>
                <th>Materi Pembelajaran</th>
                <th style="width: 55px;">H / S / I / A</th>
            </tr>
        </thead>
        <tbody>
            @forelse($detailJurnal as $i => $j)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td>{{ $j->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $j->guru->name }}</td>
                    <td>{{ $j->mapel->nama_mapel }}</td>
                    <td style="text-align:center;">{{ $j->kelas->nama }}</td>
                    <td style="text-align:center;">{{ $j->jam_ke }}</td>
                    <td>{{ $j->materi_pembelajaran }}</td>
                    <td style="text-align:center;">
                        {{ $j->presensis->where('status','H')->count() }} /
                        {{ $j->presensis->where('status','S')->count() }} /
                        {{ $j->presensis->where('status','I')->count() }} /
                        {{ $j->presensis->where('status','A')->count() }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;">Tidak ada data jurnal pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd">
        <div>
            Mengetahui,<br>Kepala SMK Negeri 1 Bangil
            <div class="space"></div>
            <b>A. SYAMSUL HADI, S.Pd., M.Si.</b><br>
            NIP. 19710406 199802 1 003
        </div>
        <div>
            Bangil, {{ now()->format('d F Y') }}<br>Waka Kurikulum
            <div class="space"></div>
            <b>................................................</b><br>
            NIP. ........................................
        </div>
    </div>

</body>
</html>
