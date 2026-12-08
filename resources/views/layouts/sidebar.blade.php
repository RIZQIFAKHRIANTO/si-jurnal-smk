<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
        <i class="fas fa-graduation-cap brand-image img-circle elevation-3 ml-3 mr-2" style="font-size: 24px; color: #60a5fa;"></i>
        <span class="brand-text font-weight-bold">SI-JURNAL SMK</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white-50"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block font-weight-bold">{{ Auth::user()->name }}</a>
                <small class="text-success">&bull; {{ strtoupper(Auth::user()->role) }}</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                {{-- MENU KHUSUS GURU --}}
                @if(Auth::user()->role === 'guru')
                    <li class="nav-header">MENU GURU MAPEL</li>
                    <li class="nav-item">
                        <a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Jadwal Hari Ini</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('guru.jurnal.index') }}" class="nav-link {{ request()->routeIs('guru.jurnal.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-pen-alt"></i>
                            <p>Isi Jurnal & Presensi</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('guru.riwayat') }}" class="nav-link {{ request()->routeIs('guru.riwayat') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat KBM Saya</p>
                        </a>
                    </li>
                @endif

                {{-- MENU KHUSUS K3 / KAJUR (9 JURUSAN) --}}
                @if(Auth::user()->role === 'k3')
                    <li class="nav-header">SUPERVISI JURUSAN</li>
                    <li class="nav-item">
                        <a href="{{ route('k3.dashboard') }}" class="nav-link {{ request()->routeIs('k3.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard Jurusan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('k3.guru') }}" class="nav-link {{ request()->routeIs('k3.guru') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chalkboard-teacher"></i>
                            <p>Guru Pengampu</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('k3.walas') }}" class="nav-link {{ request()->routeIs('k3.walas') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-tie"></i>
                            <p>Wali Kelas & Rombel</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('k3.siswa') }}" class="nav-link {{ request()->routeIs('k3.siswa') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-graduate"></i>
                            <p>Data Siswa Jurusan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('k3.jurnal') }}" class="nav-link {{ request()->routeIs('k3.jurnal*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard-check"></i>
                            <p>Validasi Jurnal KBM</p>
                        </a>
                    </li>
                @endif

                {{-- MENU KHUSUS WALI KELAS --}}
                @if(Auth::user()->role === 'walikelas')
                    <li class="nav-header">KELAS BINAAN</li>
                    <li class="nav-item">
                        <a href="{{ route('walikelas.dashboard') }}" class="nav-link {{ request()->routeIs('walikelas.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Pantau Kelas Binaan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('walikelas.presensi') }}" class="nav-link {{ request()->routeIs('walikelas.presensi') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-check"></i>
                            <p>Rekap Absensi Siswa</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('walikelas.jurnal') }}" class="nav-link {{ request()->routeIs('walikelas.jurnal') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book-open"></i>
                            <p>Jurnal Mapel Masuk</p>
                        </a>
                    </li>
                @endif

                {{-- MENU KHUSUS KURIKULUM --}}
                @if(Auth::user()->role === 'kurikulum')
                    <li class="nav-header">KURIKULUM & AKADEMIK</li>
                    <li class="nav-item">
                        <a href="{{ route('kurikulum.dashboard') }}" class="nav-link {{ request()->routeIs('kurikulum.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Monitoring KBM Sekolah</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kurikulum.jadwal.index') }}" class="nav-link {{ request()->routeIs('kurikulum.jadwal.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-table"></i>
                            <p>Master Jadwal Pelajaran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kurikulum.laporan.index') }}" class="nav-link {{ request()->routeIs('kurikulum.laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <p>Rekap & Cetak Laporan</p>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>
