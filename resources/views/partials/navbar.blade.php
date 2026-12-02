<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
            <div class="bg-primary-custom rounded text-white d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                <i class="bi bi-building"></i>
            </div>
            <span class="fw-bold" style="color: #333;">Kost <span class="text-primary-custom">Putra</span> Jaya</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center mt-3 mt-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#about">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#kamar">Daftar Kamar</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#pengumuman">Info</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#kontak">Kontak</a></li>
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    @auth
                        <a class="btn btn-outline-custom px-4 me-2" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('penghuni.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>{{ auth()->user()->username }}
                        </a>
                        <button type="button" id="navLogoutBtn" class="btn btn-danger px-4" onclick="handleLogout()">Keluar</button>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @else
                        <button type="button" id="navLoginBtn" class="btn btn-outline-custom px-4" onclick="openLoginModal()">Login</button>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
