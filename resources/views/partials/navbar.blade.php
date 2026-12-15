
<nav class="navbar navbar-expand-lg fixed-top site-nav">
    <div class="container">

        <a class="navbar-brand brand" href="{{ route('home') }}">
            <span class="brand-mark"><i class="bi bi-shop"></i></span>
            UMKM<span style="color: var(--purple)">Produk</span>
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navMenu"
                aria-controls="navMenu"
                aria-expanded="false"
                aria-label="Menu">
            <i class="bi bi-list fs-2"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                {{-- Home --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                {{-- About --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}">
                        About
                    </a>
                </li>

                {{-- Projects / Data --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('project') ? 'active' : '' }}"
                       href="{{ route('project') }}">
                        Produk
                    </a>
                </li>

                {{-- Contact --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">
                        Contact
                    </a>
                </li>

                {{-- Login / Dashboard --}}
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">

                    @auth
                        <a class="btn btn-gradient"
                           href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>
                            Dashboard
                        </a>
                    @else
                        <a class="btn btn-gradient"
                           href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Login Admin
                        </a>
                    @endauth

                </li>

            </ul>
        </div>
    </div>
</nav>
