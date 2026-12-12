<nav class="navbar navbar-expand-md bg-body border-bottom">
    <div class="container">
        <span class="navbar-brand fw-bold text-primary">JobFinder</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link @if (request()->routeIs('dashboard')) active fw-semibold @endif" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link @if (request()->routeIs('lowongan.*')) active fw-semibold @endif" href="{{ route('lowongan.index') }}">
                    @if (auth()->user()->isAdmin()) Kelola Lowongan @else Lowongan @endif
                </a></li>
                <li class="nav-item"><a class="nav-link @if (request()->routeIs('lamaran.*')) active fw-semibold @endif" href="{{ route('lamaran.index') }}">
                    @if (auth()->user()->isAdmin()) Semua Lamaran @else Lamaran Saya @endif
                </a></li>
                <li class="nav-item"><a class="nav-link @if (request()->routeIs('profile.*')) active fw-semibold @endif" href="{{ route('profile.edit') }}">Profile</a></li>
            </ul>
            <span class="navbar-text me-3">{{ auth()->user()->name }} <span class="badge text-bg-secondary">{{ auth()->user()->role }}</span></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>
</nav>
