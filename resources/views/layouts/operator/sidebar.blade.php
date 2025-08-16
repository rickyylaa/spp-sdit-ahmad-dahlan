<nav class="page-sidebar" id="sidebar">
    <div id="sidebar-collapse">
        <div class="admin-block d-flex">
            <div>
                <img src="{{ asset(AuthOperator()->getFoto()) }}" width="45px" />
            </div>
            <div class="admin-info">
                <div class="font-strong">{{ AuthOperator()->nama }}</div>
                <small>{{ ucwords(AuthOperator()->user->role) }}</small>
            </div>
        </div>
        <ul class="side-menu metismenu">
            <li class="heading">Main</li>
            <li>
                <a class="@active('operator/dashboard')" href="{{ route('operator.dashboard') }}">
                    <i class="sidebar-item-icon fas fa-tachometer-alt"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
            </li>
            <li class="heading">Data</li>
            <li>
                <a class="@active('operator/siswa')" href="{{ route('operator.siswa') }}">
                    <i class="sidebar-item-icon fas fa-users"></i>
                    <span class="nav-label">Siswa</span>
                </a>
            </li>
            <li class="heading">Manajemen</li>
            <li>
                <a class="@active('operator/tagihan')" href="{{ route('operator.tagihan') }}">
                    <i class="sidebar-item-icon fas fa-file-invoice"></i>
                    <span class="nav-label">Tagihan</span>
                </a>
            </li>
            <li class="@active('operator/pembayaran') || @active('operator/tambah/pembayaran')">
                <a href="javascript:;">
                    <i class="sidebar-item-icon fas fa-database"></i>
                    <span class="nav-label">Master Data</span>
                    <i class="fas fa-angle-left arrow"></i>
                </a>
                <ul class="nav-2-level collapse">
                    <li><a class="@active('operator/pembayaran')" href="{{ route('operator.pembayaran') }}">Pembayaran</a></li>
                    <li><a class="@active('operator/tambah/pembayaran')" href="{{ route('operator.tambahPembayaran') }}">Tambah Pembayaran</a></li>
                </ul>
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
