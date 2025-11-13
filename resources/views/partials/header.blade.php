<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top" style="box-shadow: 0 2px 20px rgba(0,0,0,0.1);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}" style="color: #e83e8c !important;">
            <i class="fas fa-gift me-2"></i>BlissBox
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}" style="color: #343a40;">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('for.him') ? 'active fw-bold' : '' }}" href="{{ route('for.him') }}" style="color: #343a40;">
                        For Him
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('for.her') ? 'active fw-bold' : '' }}" href="{{ route('for.her') }}" style="color: #343a40;">
                        For Her
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" style="color: #343a40;">
                        Occasions
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('birthday') ? 'active fw-bold' : '' }}" href="{{ route('birthday') }}">
                                <i class="fas fa-birthday-cake me-2"></i>Birthday
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('anniversary') ? 'active fw-bold' : '' }}" href="{{ route('anniversary') }}">
                                <i class="fas fa-heart me-2"></i>Anniversary
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('corporate') ? 'active fw-bold' : '' }}" href="{{ route('corporate') }}">
                                <i class="fas fa-briefcase me-2"></i>Corporate
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('products') ? 'active fw-bold' : '' }}" href="{{ route('products') }}">
                                <i class="fas fa-gifts me-2"></i>All Gifts
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active fw-bold' : '' }}" href="{{ route('contact') }}" style="color: #343a40;">
                        Contact
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <form action="{{ route('products') }}" method="GET" class="d-flex me-3">
                    <div class="input-group search-box" style="border-radius: 25px; border: 2px solid #e9ecef;">
                        <input type="text" name="search" class="form-control border-0" placeholder="Search for perfect gifts..." value="{{ request('search') }}" style="border-radius: 25px 0 0 25px;">
                        <button class="btn btn-outline-primary border-0" type="submit" style="border-radius: 0 25px 25px 0;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                <a href="{{ route('wishlist') }}" class="btn btn-outline-primary me-2 position-relative" style="border-radius: 25px; border-color: #e83e8c; color: #e83e8c;">
                    <i class="fas fa-heart"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ count(session('wishlist', [])) }}
                    </span>
                </a>
                <a href="{{ route('cart') }}" class="btn btn-outline-primary me-2 position-relative" style="border-radius: 25px; border-color: #6f42c1; color: #6f42c1;">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ array_sum(array_column(session('cart', []), 'quantity')) }}
                    </span>
                </a>
                <a href="#" class="btn text-white" style="background: linear-gradient(135deg, #e83e8c, #6f42c1); border-radius: 25px; border: none;">
                    <i class="fas fa-user me-2"></i>Account
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
.nav-link {
    position: relative;
    transition: color 0.3s ease;
    font-weight: 500;
}

.nav-link:hover {
    color: #e83e8c !important;
}

.nav-link.active {
    color: #e83e8c !important;
    font-weight: 600;
}

.nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    right: 0;
    height: 2px;
    background: #e83e8c;
    border-radius: 2px;
}

.dropdown-item.active {
    background: linear-gradient(135deg, #e83e8c, #6f42c1);
    color: white;
}

.search-box:focus-within {
    border-color: #e83e8c !important;
    box-shadow: 0 0 0 0.2rem rgba(232, 62, 140, 0.25);
}
</style>