<nav class="page-sidebar" id="sidebar">
    <div id="sidebar-collapse">
        <div class="admin-block d-flex">
            <div>
                <img src="{{ asset(AuthAdmin()->getFoto()) }}" width="45px" />
            </div>
            <div class="admin-info">
                <div class="font-strong">{{ AuthAdmin()->nama }}</div>
                <small>{{ ucwords(AuthAdmin()->user->role) }}</small>
            </div>
        </div>
        <ul class="side-menu metismenu">
            <li class="heading">Main</li>
            <li>
                <a class="@active('admin/dashboard')" href="{{ route('admin.dashboard') }}">
                    <i class="sidebar-item-icon fas fa-tachometer-alt"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
            </li>
            <li class="heading">Data</li>
            <li>
                <a class="@active('admin/kepsek')" href="{{ route('admin.kepsek') }}">
                    <i class="sidebar-item-icon fas fa-user-tie"></i>
                    <span class="nav-label">Kepala Sekolah</span>
                </a>
            </li>
            <li>
                <a class="@active('admin/operator')" href="{{ route('admin.operator') }}">
                    <i class="sidebar-item-icon fas fa-user-cog"></i>
                    <span class="nav-label">Operator</span>
                </a>
            </li>
            <li class="@active('admin/wali') || @active('admin/kelas') || @active('admin/siswa')">
                <a href="javascript:;">
                    <i class="sidebar-item-icon fas fa-database"></i>
                    <span class="nav-label">Master Data</span>
                    <i class="fas fa-angle-left arrow"></i>
                </a>
                <ul class="nav-2-level collapse">
                    <li><a class="@active('admin/wali')" href="{{ route('admin.wali') }}">Wali</a></li>
                    <li><a class="@active('admin/kelas')" href="{{ route('admin.kelas') }}">Kelas</a></li>
                    <li><a class="@active('admin/siswa')" href="{{ route('admin.siswa') }}">Siswa</a></li>
                </ul>
            </li>
            <li class="heading">Manajemen</li>
            <li class="@active('admin/pembayaran') || @active('admin/tambah/pembayaran')">
                <a href="javascript:;">
                    <i class="sidebar-item-icon fas fa-database"></i>
                    <span class="nav-label">Transaksi</span>
                    <i class="fas fa-angle-left arrow"></i>
                </a>
                <ul class="nav-2-level collapse">
                    <li><a class="@active('admin/pembayaran')" href="{{ route('admin.pembayaran') }}">Pembayaran</a></li>
                    <li><a class="@active('admin/tambah/pembayaran')" href="{{ route('admin.tambahPembayaran') }}">Tambah Pembayaran</a></li>
                </ul>
            </li>
            <li>
                <a class="@active('admin/spp')" href="{{ route('admin.spp') }}">
                    <i class="sidebar-item-icon fas fa-money-bill-wave"></i>
                    <span class="nav-label">SPP</span>
                </a>
            </li>
            <li>
                <a class="@active('admin/tagihan')" href="{{ route('admin.tagihan') }}">
                    <i class="sidebar-item-icon fas fa-file-invoice-dollar"></i>
                    <span class="nav-label">Tagihan</span>
                </a>
            </li>
            <li>
                <a class="@active('admin/laporan/pembayaran')" href="{{ route('admin.laporan') }}">
                    <i class="sidebar-item-icon fas fa-file-alt"></i>
                    <span class="nav-label">Laporan</span>
                </a>
            </li>
            <li class="heading">Lainnya</li>
            <li>
                <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                    @csrf
                </form>
                <a href="javascript:;" onclick="document.getElementById('logout-form').submit();">
                    <i class="sidebar-item-icon fas fa-sign-out-alt"></i>
                    <span class="nav-label">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
