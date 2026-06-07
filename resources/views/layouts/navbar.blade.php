<nav class="navbar navbar-expand-lg navbar-custom px-4 py-2">
    <div class="container-fluid">
        <button class="btn btn-outline-dark me-3 d-lg-none" id="sidebarCollapse">
            <i class="bi bi-list"></i>
        </button>
        
        <div class="d-flex flex-column">
            <span class="fs-5 fw-bold text-dark">PKL Connect SIJA SMKN 6 MALANG</span>
            <small class="text-muted d-none d-md-block">Sistem Informasi Pendaftaran dan Monitoring Prakerin Terpadu</small>
        </div>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <span class="badge bg-primary px-3 py-2 text-capitalize">Akses: {{ Auth::user()->role }}</span>
                </li>
            </ul>
        </div>
    </div>
</nav>