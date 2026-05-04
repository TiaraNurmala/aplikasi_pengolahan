<nav class="pc-sidebar">
    <div class="navbar-wrapper">

        <!-- Logo -->
        <div class="m-header">
            <a href="{{ route('dashboard.index') }}" class="b-brand text-primary">
                <img src="{{ asset('assets/images/logo-dark.svg') }}" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>

        <!-- Menu -->
        <div class="navbar-content">
            <ul class="pc-navbar">

                <!-- Dashboard -->
                <li class="pc-item">
                    <a href="{{ route('dashboard.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <!-- USER -->
                @if(auth()->check() && auth()->user()->role == 'user')
                <li class="pc-item">
                    <a href="{{ route('user.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-users"></i></span>
                        <span class="pc-mtext">Kelola Data Petugas</span>
                    </a>
                </li>
                @endif

                <!-- SCAN -->
                @if(auth()->check() && auth()->user()->role == 'scan')
                <li class="pc-item">
                    <a href="{{ route('dokumen.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-folder"></i></span>
                        <span class="pc-mtext">Scan SKKP</span>
                    </a>
                </li>
                @endif

                 <li class="pc-item">
                    <a href="{{ route('penaksir.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-user"></i></span>
                        <span class="pc-mtext">Kelola Data Penaksir</span>
                    </a>
                </li>

                <!-- ARSIP -->
                @if(auth()->check() && auth()->user()->role == 'arsip')
                <li class="pc-item">
                    <a href="{{ route('skkp.index') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-file-text"></i></span>
                        <span class="pc-mtext">Kelola Data SKKP</span>
                    </a>
                </li>


                @endif

                <!-- 🔥 LOGOUT -->
                <li class="pc-item">
                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="pc-link border-0 bg-transparent w-100 text-start">
                            <span class="pc-micon"><i class="ti ti-logout"></i></span>
                            <span class="pc-mtext">Logout</span>
                        </button>
                    </form>
                </li>

            </ul>
        </div>

    </div>
</nav>
