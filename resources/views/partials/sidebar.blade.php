<aside class="sidebar" id="sidebar">
    <a href="{{ route('home') }}" class="brand">
        <span class="brand-mark"><i class="bi bi-shop"></i></span>
        UMKM Admin
    </a>

    <div class="menu-label">Menu</div>
    <nav>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <a href="{{ route('admin.produk.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.produk.index', 'admin.produk.show', 'admin.produk.edit') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i> Data Produk UMKM
        </a>

        <a href="{{ route('admin.produk.create') }}"
           class="nav-item-link {{ request()->routeIs('admin.produk.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle-fill"></i> Tambah Data
        </a>

        <a href="{{ route('admin.produk.pdf') }}" target="_blank" class="nav-item-link">
            <i class="bi bi-file-earmark-pdf-fill"></i> Laporan PDF
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}" class="nav-item-link">
            <i class="bi bi-house-door-fill"></i> Lihat Website
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item-link">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</aside>
