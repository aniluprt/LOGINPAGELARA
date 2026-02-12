<nav class="sidebar">
    <div class="sidebar-logo">
        <i class="fas fa-bolt"></i>
        <span class="logo-text">EV Manager</span>
    </div>

    <ul class="sidebar-nav">
        <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('live-map') ? 'active' : '' }}">
            <a href="{{ route('live-map') }}">
                <i class="fas fa-map-marker-alt"></i>
                <span>Live Map</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('charging-stations') ? 'active' : '' }}">
            <a href="{{ route('charging-stations') }}">
                <i class="fas fa-charging-station"></i>
                <span>Charging Stations</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('battery-status') ? 'active' : '' }}">
            <a href="{{ route('battery-status') }}">
                <i class="fas fa-battery-three-quarters"></i>
                <span>Battery Status</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('trip-history') ? 'active' : '' }}">
            <a href="{{ route('trip-history') }}">
                <i class="fas fa-route"></i>
                <span>Trip History</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('notifications') ? 'active' : '' }}">
            <a href="{{ route('notifications') }}">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
                @php
                    // Get unread notifications count directly from the user
                    $unreadCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
                @endphp
                @if ($unreadCount > 0)
                    <span class="badge">{{ $unreadCount }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('settings') ? 'active' : '' }}">
            <a href="{{ route('settings') }}">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
        <li class="nav-item logout">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="vehicle-status">
            <div class="status-indicator connected"></div>
            <span>Vehicle Connected</span>
        </div>
    </div>
</nav>
