<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="/">{{ setting('app_name') }}</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="/">DIGI</a>
        </div>
        <ul class="sidebar-menu">
            {{-- <li class="menu-header">Dashboard</li>
            <li class="{{ request()->is('home') ? 'active' : '' }}">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li> --}}
            <li class="{{ request()->is('lottery') ? 'active' : '' }}">
                <a href="{{ route('lottery.index') }}" class="nav-link">
                    <i class="bi bi-book"></i>
                    <span>Undian</span>
                </a>
            </li>
            <li class="menu-header">Master</li>
            <li class="{{ request()->is('prizes') ? 'active' : '' }}">
                <a href="{{ route('prizes.index') }}" class="nav-link">
                    <i class="bi bi-tags"></i>
                    <span>Hadiah</span>
                </a>
            </li>
            <li class="{{ request()->is('coupons') ? 'active' : '' }}">
                <a href="{{ route('coupons.index') }}" class="nav-link">
                    <i class="bi bi-ticket"></i>
                    <span>Kupon</span>
                </a>
            </li>
            <li class="{{ request()->is('winners') ? 'active' : '' }}">
                <a href="{{ route('winners.index') }}" class="nav-link">
                    <i class="bi bi-trophy"></i>
                    <span>Pemenang</span>
                </a>
            </li>
            <li class="{{ request()->is('settings') ? 'active' : '' }}">
                <a href="{{ route('settings.index') }}" class="nav-link">
                    <i class="bi bi-gear"></i>
                    <span>Setting</span>
                </a>
            </li>
        </ul>
    </aside>
</div>
