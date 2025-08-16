<nav class="page-sidebar" id="sidebar">
    <div id="sidebar-collapse">
        <div class="admin-block d-flex">
            <div>
                <img src="{{ asset(AuthWali()->getFoto()) }}" width="45px" />
            </div>
            <div class="admin-info">
                <div class="font-strong">{{ AuthWali()->nama }}</div>
                <small>{{ ucwords(AuthWali()->user->role) }}</small>
            </div>
        </div>
        <ul class="side-menu metismenu">
            <li class="heading">Main</li>
            <li>
                <a class="@active('wali/dashboard')" href="{{ route('wali.dashboard') }}">
                    <i class="sidebar-item-icon fas fa-tachometer-alt"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
            </li>
            <li class="heading">Data</li>
            <li>
                <a class="@active('wali/siswa')" href="{{ route('wali.siswa') }}">
                    <i class="sidebar-item-icon fas fa-user-graduate"></i>
                    <span class="nav-label">Siswa</span>
                </a>
            </li>
            <li class="heading">Manajemen</li>
            <li>
                <a class="@active('wali/tagihan')" href="{{ route('wali.tagihan') }}">
                    <i class="sidebar-item-icon fas fa-file-invoice"></i>
                    <span class="nav-label">Tagihan</span>
                </a>
            </li>
            <li>
                <a class="@active('wali/pembayaran')" href="{{ route('wali.pembayaran') }}">
                    <i class="sidebar-item-icon fas fa-credit-card"></i>
                    <span class="nav-label">Pembayaran</span>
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
