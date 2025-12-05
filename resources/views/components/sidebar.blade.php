<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('template/assets/images/logo/logo.svg') }}" alt="Logo">
                    </a>
                </div>
                 <!-- Tombol Dark Mode -->
                 <div class="form-check form-switch fs-6">
                    <input class="form-check-input  me-0" type="checkbox" id="toggle-dark" >
                    <label class="form-check-label" ></label>
                </div>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block">
                        <i class="bi bi-x bi-middle"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                {{-- Dashboard --}}
                <li class="sidebar-item {{ Request::is('/') ? 'active' : '' }}">
                    <a href="{{ url('/') }}" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- Dropdown Tabel --}}
                <li class="sidebar-item has-sub {{ Request::is('table*') || Request::is('karyawan*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link" data-bs-toggle="collapse" data-bs-target="#submenuTable" aria-expanded="false">
                        <i class="bi bi-table"></i>
                        <span>Tabel</span>
                    </a>
                    <ul class="submenu collapse ms-3 {{ Request::is('table*') || Request::is('karyawan*') ? 'show' : '' }}" id="submenuTable">
                        <li class="submenu-item {{ Request::is('table*') ? 'active' : '' }}">
                            <a href="{{ url('table') }}" class="sidebar-link">
                                <i class="bi bi-box-seam me-2"></i> Barang
                            </a>
                        </li>
                        <li class="submenu-item {{ Request::is('karyawan*') ? 'active' : '' }}">
                            <a href="{{ route('karyawan.index') }}" class="sidebar-link">
                                <i class="bi bi-people-fill me-2"></i> Karyawan
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>