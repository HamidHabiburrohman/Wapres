<div class="navbar-top">
    <h4>@yield('title')</h4>
    <div class="dropdown user-dropdown">
        <i class="fas fa-user-circle"></i>
        <span>{{ Auth::user()->name }}</span>
        <i class="fas fa-chevron-down small"></i>
        <div class="dropdown-menu dropdown-menu-end">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>
