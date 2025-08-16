<nav class="page-sidebar" id="sidebar">
    <div id="sidebar-collapse">
        <div class="admin-block d-flex">
            <div>
                <img src="{{ asset(AuthKepsek()->getFoto()) }}" width="45px" />
            </div>
            <div class="admin-info">
                <div class="font-strong">{{ AuthKepsek()->getNamaTanpaGelar() }}</div>
                <small>{{ ucwords(AuthKepsek()->user->role) }}</small>
            </div>
        </div>
        <ul class="side-menu metismenu">
            <li class="heading">Main</li>
            <li>
                <a class="@active('kepsek/dashboard')" href="{{ route('kepsek.dashboard') }}">
                    <i class="sidebar-item-icon fas fa-tachometer-alt"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
            </li>
            <li class="heading">Manajemen</li>
            <li>
                <a class="@active('kepsek/laporan/pembayaran')" href="{{ route('kepsek.laporan') }}">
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
