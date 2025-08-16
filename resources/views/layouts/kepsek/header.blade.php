<header class="header">
    <div class="page-brand">
        <a href="{{ route('kepsek.dashboard') }}" class="link">
            <span class="brand">SDIT
                <span class="brand-tip ml-2">Ahmad Dahlan</span>
            </span>
            <span class="brand-mini">AD</span>
        </a>
    </div>
    <div class="flexbox flex-1">
        <ul class="nav navbar-toolbar">
            <li>
                <a class="nav-link sidebar-toggler js-sidebar-toggler">
                    <i class="ti-menu"></i>
                </a>
            </li>
        </ul>
        <ul class="nav navbar-toolbar">
            <li class="dropdown dropdown-user">
                <a class="nav-link dropdown-toggle link" data-toggle="dropdown">
                    <img src="{{ asset(AuthKepsek()->getFoto()) }}">
                    <span>{{ AuthKepsek()->getNama() }}</span>
                    <i class="fa fa-angle-down m-l-5"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                    <a href="javascript:;" class="dropdown-item text-center">
                        {{ AuthKepsek()->getNamaTanpaGelar() }}
                    </a>
                    <li class="dropdown-divider"></li>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                        @csrf
                    </form>
                    <a href="javascript:;" class="dropdown-item" onclick="document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out-alt"></i>Logout
                    </a>
                </ul>
            </li>
        </ul>
    </div>
</header>
