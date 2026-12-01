<nav class="navbar navbar-expand-lg navbar-libby">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span>Libby</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLibby">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarLibby">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                {{-- MENU KHUSUS USER (Termasuk yang belum login) --}}
                @if(!auth()->check() || !auth()->user()->is_admin)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        <i class="bi bi-info-circle me-1"></i> About
                    </a>
                </li>
                @endif

                @auth
                {{-- MENU CHAT (Berlaku untuk Admin & User) --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('chat.*') || request()->routeIs('admin.chat.*') ? 'active' : '' }}" href="{{ auth()->user()->is_admin ? route('admin.chat.index') : route('chat.index') }}">
                        <i class="bi bi-chat-dots me-1"></i> Chat
                    </a>
                </li>

                {{-- MENU PESANAN (DIBEDAKAN ADMIN & USER) --}}
                @if(auth()->user()->is_admin)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                        <i class="bi bi-receipt me-1"></i> Kelola Pesanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}" href="{{ route('admin.books.index') }}">
                        <i class="bi bi-book me-1"></i> Kelola Buku
                    </a>
                </li>
                <li class="nav-item">
                    {{-- TAMBAHAN MENU KATEGORI --}}
                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags me-1"></i> Kelola Kategori
                    </a>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                        <i class="bi bi-bag me-1"></i> Pesanan Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('member.card') ? 'active' : '' }}" href="{{ route('member.card') }}">
                        <i class="bi bi-credit-card me-1"></i> Kartu Member
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart me-1"></i> Keranjang
                    </a>
                </li>
                @endif

                {{-- MENU PROFIL / DROPDOWN (Semua Role) --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="avatar" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover; border: 1px solid var(--blue);">
                        @else
                        <i class="bi bi-person-circle"></i>
                        @endif
                        {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="background: var(--navy-blue); border: 1px solid rgba(136,146,176,.2);">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}" style="color: var(--grey-light);">
                                <i class="bi bi-gear me-1"></i> Edit Profil
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider" style="border-color: rgba(136,146,176,.2);">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" style="color: #fecaca;">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                {{-- MENU BELUM LOGIN --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary-libby ms-lg-2" href="{{ route('register') }}">Daftar</a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- SCRIPT NOTIFIKASI CHAT UNTUK ADMIN --}}
@auth
@if(auth()->user()->is_admin)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!window.Echo) return;
        window.Echo.private('admin.notifications')
            .listen('.chat.notify', () => {
                const badge = document.getElementById('navUnread');
                if (badge) {
                    badge.textContent = (parseInt(badge.textContent) || 0) + 1;
                    badge.classList.remove('d-none');
                }
            });
    });
</script>
@endif
@endauth
