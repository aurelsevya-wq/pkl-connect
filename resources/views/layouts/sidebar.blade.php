<div class="sidebar d-flex flex-column p-3">
    <div class="d-flex align-items-center mb-4 text-white text-decoration-none">
        <i class="bi bi-link-45deg fs-2 text-primary me-2"></i>
        <span class="fs-4 fw-bold">PKL Connect</span>
    </div>
    <hr>
    
    <ul class="nav nav-pills flex-column mb-auto">
        @auth
            {{-- ADMIN --}}
            @if(Auth::user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.dudi.index') }}" class="nav-link {{ Request::is('admin/dudi*') ? 'active' : '' }}">
                        <i class="bi bi-building me-2"></i> Data DUDI
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ Request::is('admin/siswa*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i> Data Siswa
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.guru.index') }}" class="nav-link {{ Request::is('admin/guru*') ? 'active' : '' }}">
                        <i class="bi bi-person-bounding-box me-2"></i> Data Guru
                    </a>
                </li>
                <li class="mb-3">
                    <a href="{{ route('admin.booking.index') }}" class="nav-link {{ Request::is('admin/booking*') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark me-2"></i> Booking PKL
                    </a>
                </li>

            {{-- SISWA --}}
            @elseif(Auth::user()->role === 'siswa')
                <li class="nav-item">
                    <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ Request::is('siswa/dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('siswa.profile') }}" class="nav-link {{ Request::is('siswa/profile*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> Profil Saya
                    </a>
                </li>
                <li>
                    <a href="{{ route('siswa.booking.index') }}" class="nav-link {{ Request::is('siswa/booking*') ? 'active' : '' }}">
                        <i class="bi bi-building-add me-2"></i> Daftar DUDI & Booking
                    </a>
                </li>
                <li class="mb-3">
                    <a href="{{ route('siswa.riwayat') }}" class="nav-link {{ Request::is('siswa/riwayat*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history me-2"></i> Riwayat Booking
                    </a>
                </li>

            {{-- KAKONSLI --}}
            @elseif(Auth::user()->role === 'kakonsli')
                <li class="nav-item">
                    <a href="{{ route('kakonsli.dashboard') }}" class="nav-link {{ Request::is('kakonsli/dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('kakonsli.profile') }}" class="nav-link {{ Request::is('kakonsli/profile*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> Profil Kakonsli
                    </a>
                </li>
                <li>
                    <a href="{{ route('kakonsli.siswa.index') }}" class="nav-link {{ Request::is('kakonsli/siswa*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i> Monitoring Siswa
                    </a>
                </li>
                <li class="mb-3">
                    {{-- ROUTE DIPERBAIKI KE kakonsli.booking.index --}}
                    <a href="{{ route('kakonsli.booking.index') }}" class="nav-link {{ Request::is('kakonsli/booking*') ? 'active' : '' }}">
                        <i class="bi bi-journals me-2"></i> Riwayat Booking
                    </a>
                </li>

            {{-- WALIKELAS --}}
            @elseif(Auth::user()->role === 'walikelas')
                <li class="nav-item">
                    <a href="{{ route('walikelas.dashboard') }}" class="nav-link {{ Request::is('walikelas/dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('walikelas.profile') }}" class="nav-link {{ Request::is('walikelas/profile*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> Profil Wali Kelas
                    </a>
                </li>
                <li>
                    <a href="{{ route('walikelas.siswa.index') }}" class="nav-link {{ Request::is('walikelas/siswa*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i> Siswa Kelas Diampu
                    </a>
                </li>
                <li class="mb-3">
                    <a href="{{ route('walikelas.booking.riwayat') }}" class="nav-link {{ Request::is('walikelas/booking*') ? 'active' : '' }}">
                        <i class="bi bi-journals me-2"></i> Riwayat Booking
                    </a>
                </li>
            @endif

            <hr class="text-white-50 my-1">
            <li>
                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link text-danger fw-semibold">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout Sistem
                    </a>
                </form>
            </li>
        @endauth
    </ul>

    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <strong>{{ Auth::user()->username }}</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="{{ route('developer.team') }}">Team Developer</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>