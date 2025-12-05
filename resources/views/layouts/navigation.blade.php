<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top border-bottom">
    <div class="container-lg">
        <div class="d-flex align-items-center justify-content-between w-100">
            <!-- Logo/Brand -->
            <a class="navbar-brand fw-bold me-4" href="/">
                <i class="fas fa-shopping-bag me-2" style="color: #667eea;"></i>
                {{ config('app.name', 'ECommerce') }}
            </a>

            <!-- Navigation Links (Desktop) -->
            <ul class="navbar-nav d-none d-lg-flex gap-3 me-auto">
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('/')) active @endif" href="/">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('products*')) active @endif" href="/products">
                        <i class="fas fa-th me-1"></i>Produk
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('orders*')) active @endif" href="/orders">
                        <i class="fas fa-receipt me-1"></i>Pesanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('cart*')) active @endif" href="/cart">
                        <i class="fas fa-shopping-cart me-1"></i>Keranjang
                        <span class="badge bg-danger ms-1" id="cart-count">{{ \App\Models\CartItem::where('user_id', auth()->id())->count() }}</span>
                    </a>
                </li>
                @endauth
            </ul>

            <!-- Right Side: Auth (Desktop) -->
            <div class="d-none d-lg-flex align-items-center gap-2">
                @auth
                <!-- Admin Link -->
                @if(Auth::user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm" title="Admin Dashboard">
                    <i class="fas fa-cog me-1"></i>Admin
                </a>
                @endif
                
                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-2"></i><span>{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user me-2"></i>Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button class="dropdown-item" type="submit" style="cursor: pointer;">
                                    <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <!-- Guest Auth Buttons -->
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i>Masuk
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-user-plus me-1"></i>Daftar
                </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMobile" aria-controls="navbarMobile" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="collapse navbar-collapse d-lg-none" id="navbarMobile">
            <ul class="navbar-nav w-100 mt-3">
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('/')) active @endif" href="/">
                        <i class="fas fa-home me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('products*')) active @endif" href="/products">
                        <i class="fas fa-th me-1"></i>Produk
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('orders*')) active @endif" href="/orders">
                        <i class="fas fa-receipt me-1"></i>Pesanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('cart*')) active @endif" href="/cart">
                        <i class="fas fa-shopping-cart me-1"></i>Keranjang
                        <span class="badge bg-danger ms-1">{{ \App\Models\CartItem::where('user_id', auth()->id())->count() }}</span>
                    </a>
                </li>
                <li class="nav-item border-top pt-2 mt-2">
                    <a class="nav-link" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user me-1"></i>Profil Saya
                    </a>
                </li>
                @if(Auth::user()->is_admin)
                <li class="nav-item">
                    <a class="nav-link text-warning fw-bold" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-cog me-1"></i>Admin Dashboard
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-link btn btn-link text-danger" type="submit" style="cursor: pointer; text-decoration: none;">
                            <i class="fas fa-sign-out-alt me-1"></i>Keluar
                        </button>
                    </form>
                </li>
                @else
                <li class="nav-item border-top pt-2 mt-2">
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i>Masuk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">
                        <i class="fas fa-user-plus me-1"></i>Daftar
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
        </div>
    </div>
</nav>
