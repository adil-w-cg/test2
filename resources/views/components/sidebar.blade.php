<nav class="app-sidebar horizontal-nav" style="background: #ffffff; border-bottom: 2px solid #e8e8e8; padding: 0; position: relative;">
    <div class="container-fluid">
        <ul class="nav flex-nowrap" style="padding: 0; gap: 0; overflow-x: auto; scrollbar-width: none;">

            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link"
                   style="padding: 13px 20px; display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 0.875rem; border-radius: 0; border-bottom: 3px solid {{ request()->routeIs('dashboard') ? '#1e2d6b' : 'transparent' }}; color: {{ request()->routeIs('dashboard') ? '#1e2d6b' : '#6b7280' }}; white-space: nowrap; margin-bottom: -2px;">
                    <i class="bx bx-home" style="font-size: 1.15rem;"></i>
                    <span>Dashboard</span>
                </a>
            </li>

        </ul>
    </div>
</nav>

<style>
.app-sidebar .nav::-webkit-scrollbar { display: none; }
.app-sidebar .nav-link { background: transparent !important; }
.app-sidebar .nav-link:hover { color: #1e2d6b !important; }
</style>
