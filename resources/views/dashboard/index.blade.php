@extends('layouts.app')

@section('content')
    <!-- Welcome & Status Bar -->
    <div class="status-bar">
        <div class="status-item">
            <i class="fas fa-clock"></i>
            <span id="current-date">{{ now()->format('l, F j, Y') }}</span>
        </div>
        <div class="status-item">
            <i class="fas fa-map-pin"></i>
            <span>Location: {{ $vehicleLocation ?? 'Tracking...' }}</span>
        </div>
        <div class="status-item">
            <i class="fas fa-thermometer-half"></i>
            <span>Outside Temp: 22°C</span>
        </div>
    </div>

    <!-- Key EV Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Battery Level</h3>
                <div class="stat-icon primary">
                    <i class="fas fa-battery-three-quarters"></i>
                </div>
            </div>
            <div class="stat-value">{{ $batteryLevel ?? 78 }}%</div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $batteryLevel ?? 78 }}%"></div>
            </div>
            <div class="stat-subtext">Time to full:
                {{ ($chargingStatus ?? 'not_charging') == 'charging' ? '2h 15m' : 'Not charging' }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Estimated Range</h3>
                <div class="stat-icon success">
                    <i class="fas fa-road"></i>
                </div>
            </div>
            <div class="stat-value">{{ $estimatedRange ?? 245 }} km</div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ (($estimatedRange ?? 245) / ($maxRange ?? 320)) * 100 }}%">
                </div>
            </div>
            <div class="stat-subtext">Max range: {{ $maxRange ?? 320 }} km</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Charging Status</h3>
                <div class="stat-icon {{ ($chargingStatus ?? 'not_charging') == 'charging' ? 'warning' : 'info' }}">
                    <i class="fas {{ ($chargingStatus ?? 'not_charging') == 'charging' ? 'fa-bolt' : 'fa-plug' }}"></i>
                </div>
            </div>
            <div class="stat-value">{{ ucfirst($chargingStatus ?? 'not_charging') }}</div>
            <div class="stat-subtext">
                {{ ($chargingStatus ?? 'not_charging') == 'charging' ? 'Connected to AC Fast Charger' : 'Ready to charge' }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Vehicle Health</h3>
                <div class="stat-icon info">
                    <i class="fas fa-heartbeat"></i>
                </div>
            </div>
            <div class="stat-value">Excellent</div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: 95%"></div>
            </div>
            <div class="stat-subtext">Next service: {{ $nextServiceDate ?? now()->addDays(45)->format('M j, Y') }}</div>
        </div>
    </div>

    <!-- Live Map & Quick Actions Section -->
    <div class="main-content-grid">
        <!-- Live Map Container -->
        <div class="map-container">
            <div class="section-header">
                <h2><i class="fas fa-map-marked-alt"></i> Live Vehicle Location</h2>
                <button class="btn-map-action">
                    <i class="fas fa-map-pin"></i> Set Destination
                </button>
            </div>
            <div id="liveMap"></div>
            <div class="map-info">
                <div class="map-info-item">
                    <i class="fas fa-car"></i>
                    <span>Lat: {{ $vehicleLat ?? '51.505' }}, Lng: {{ $vehicleLng ?? '-0.09' }}</span>
                </div>
                <div class="map-info-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Speed: {{ $currentSpeed ?? '0' }} km/h</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions Panel -->
        <div class="quick-actions-panel">
            <div class="section-header">
                <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            </div>

            <div class="actions-grid">
                <button class="action-card" id="findChargingStation">
                    <div class="action-icon charging">
                        <i class="fas fa-charging-station"></i>
                    </div>
                    <h3>Find Nearest Charging Station</h3>
                    <p>Locate available charging points near you</p>
                </button>

                <button class="action-card" id="chargeControl"
                    data-charging="{{ ($chargingStatus ?? 'not_charging') == 'charging' ? 'true' : 'false' }}">
                    <div class="action-icon {{ ($chargingStatus ?? 'not_charging') == 'charging' ? 'active' : '' }}">
                        <i class="fas fa-plug"></i>
                    </div>
                    <h3>{{ ($chargingStatus ?? 'not_charging') == 'charging' ? 'Stop Charging' : 'Start Charging' }}</h3>
                    <p>Remote charging control</p>
                </button>

                <button class="action-card" id="tripHistory">
                    <div class="action-icon trip">
                        <i class="fas fa-route"></i>
                    </div>
                    <h3>View Trip History</h3>
                    <p>Review past journeys and efficiency</p>
                </button>

                <button class="action-card" id="scheduleService">
                    <div class="action-icon service">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Schedule Vehicle Service</h3>
                    <p>Book maintenance appointment</p>
                </button>

                <button class="action-card" id="climateControl">
                    <div class="action-icon climate">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <h3>Climate Control</h3>
                    <p>Pre-condition your vehicle</p>
                </button>

                <button class="action-card" id="vehicleLock">
                    <div class="action-icon lock">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3>Lock/Unlock Vehicle</h3>
                    <p>Remote security control</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Recent Trips & Notifications -->
    <div class="secondary-content-grid">
        <!-- Recent Trips -->
        <div class="recent-trips">
            <div class="section-header">
                <h2><i class="fas fa-history"></i> Recent Trips</h2>
                <a href="{{ route('trip-history') }}" class="view-all">View All</a>
            </div>
            <div class="trip-list">
                @forelse($recentTrips ?? [] as $trip)
                    <div class="trip-item">
                        <div class="trip-icon">
                            <i class="fas fa-{{ $trip['type'] === 'work' ? 'briefcase' : 'shopping-cart' }}"></i>
                        </div>
                        <div class="trip-details">
                            <h4>{{ $trip['destination'] }}</h4>
                            <p>{{ $trip['date'] }} • {{ $trip['distance'] }} km • {{ $trip['efficiency'] }} kWh/km</p>
                        </div>
                        <div class="trip-distance">
                            {{ $trip['distance'] }} km
                        </div>
                    </div>
                @empty
                    <div class="no-trips">
                        <i class="fas fa-route"></i>
                        <p>No recent trips found</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Notifications -->
        <div class="recent-notifications">
            <div class="section-header">
                <h2><i class="fas fa-bell"></i> Notifications</h2>
                <a href="{{ route('notifications') }}" class="view-all">View All</a>
            </div>
            <div class="notification-list">
                @forelse($recentNotifications ?? [] as $notification)
                    <div class="notification-item {{ $notification['unread'] ? 'unread' : '' }}">
                        <div class="notification-icon">
                            <i class="fas fa-{{ $notification['icon'] ?? 'info-circle' }}"></i>
                        </div>
                        <div class="notification-content">
                            <h4>{{ $notification['title'] }}</h4>
                            <p>{{ $notification['message'] }}</p>
                            <span class="notification-time">{{ $notification['time_ago'] }}</span>
                        </div>
                    </div>
                @empty
                    <div class="no-notifications">
                        <i class="fas fa-bell-slash"></i>
                        <p>No new notifications</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Map will be initialized in dashboard.js
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize dashboard functionality
            if (typeof window.dashboard !== 'undefined') {
                window.dashboard.init();
            }
        });
    </script>
@endsection
