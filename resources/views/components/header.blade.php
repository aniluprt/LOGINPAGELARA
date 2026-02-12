<header class="dashboard-header">
    <div class="header-left">
        <button class="menu-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="welcome-section">
            <h1>Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="current-status">
                <i class="fas fa-car"></i>
                @php
                    // Get vehicle name or use default
                    $vehicleName = 'My EV'; // Default
                    // In the future, you can get this from the user's vehicle
                @endphp
                Vehicle: {{ $vehicleName }} •
                Last updated: <span id="current-time">{{ now()->format('h:i A') }}</span>
            </p>
        </div>
    </div>

    <div class="header-right">
        <div class="header-actions">
            <button class="btn-action" id="refreshData" title="Refresh Data">
                <i class="fas fa-sync-alt"></i>
            </button>
            <button class="btn-action" id="fullscreenToggle" title="Fullscreen">
                <i class="fas fa-expand"></i>
            </button>
        </div>
        <div class="user-profile">
            @php
                // Generate avatar URL
                $avatarUrl =
                    'https://ui-avatars.com/api/?name=' .
                    urlencode(Auth::user()->name) .
                    '&color=FFFFFF&background=3b82f6';
            @endphp
            <img src="{{ $avatarUrl }}" alt="{{ Auth::user()->name }}">
        </div>
    </div>
</header>
