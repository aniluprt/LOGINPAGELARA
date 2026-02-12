<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the main dashboard
     */
    public function index()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Get vehicle data (in a real app, this would come from database/API)
        $vehicleData = $this->getVehicleData();

        // Prepare dashboard data
        $dashboardData = [
            'user' => Auth::user(),
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
            ],
            'batteryLevel' => $vehicleData['battery_level'] ?? 78,
            'estimatedRange' => $vehicleData['estimated_range'] ?? 245,
            'maxRange' => $vehicleData['max_range'] ?? 320,
            'chargingStatus' => $vehicleData['charging_status'] ?? 'not_charging',
            'nextServiceDate' => $vehicleData['next_service'] ?? now()->addDays(45)->format('M j, Y'),
            'vehicleLat' => $vehicleData['latitude'] ?? 51.505,
            'vehicleLng' => $vehicleData['longitude'] ?? -0.09,
            'vehicleLocation' => $vehicleData['location'] ?? 'London, UK',
            'currentSpeed' => $vehicleData['speed'] ?? 0,
            'outsideTemp' => $vehicleData['outside_temp'] ?? 22,
            'recentTrips' => $this->getRecentTrips(),
            'recentNotifications' => $this->getRecentNotifications(),
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ];

        return view('dashboard.index', $dashboardData);
    }

    /**
     * Show live map page
     */
    public function liveMap()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $vehicleData = $this->getVehicleData();

        return view('pages.live-map', [
            'title' => 'Live Vehicle Map',
            'user' => Auth::user(),
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
            ],
            'vehicleLat' => $vehicleData['latitude'] ?? 51.505,
            'vehicleLng' => $vehicleData['longitude'] ?? -0.09,
            'vehicleLocation' => $vehicleData['location'] ?? 'London, UK',
            'batteryLevel' => $vehicleData['battery_level'] ?? 78,
            'estimatedRange' => $vehicleData['estimated_range'] ?? 245,
            'currentSpeed' => $vehicleData['speed'] ?? 0,
            'chargingStations' => $this->getChargingStations(),
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * Show charging stations page
     */
    public function chargingStations()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $vehicleData = $this->getVehicleData();

        return view('pages.charging-stations', [
            'title' => 'Charging Stations',
            'user' => Auth::user(),
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
            ],
            'batteryLevel' => $vehicleData['battery_level'] ?? 78,
            'estimatedRange' => $vehicleData['estimated_range'] ?? 245,
            'currentLocation' => $vehicleData['location'] ?? 'London, UK',
            'stations' => $this->getChargingStations(),
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * Show battery status page
     */
    public function batteryStatus()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $vehicleData = $this->getVehicleData();

        return view('pages.battery-status', [
            'title' => 'Battery Status',
            'user' => Auth::user(),
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
            ],
            'batteryLevel' => $vehicleData['battery_level'] ?? 78,
            'estimatedRange' => $vehicleData['estimated_range'] ?? 245,
            'maxRange' => $vehicleData['max_range'] ?? 320,
            'chargingStatus' => $vehicleData['charging_status'] ?? 'not_charging',
            'chargingHistory' => $this->getChargingHistory(),
            'batteryHealth' => $vehicleData['battery_health'] ?? 'Excellent',
            'lastCharged' => $vehicleData['last_charged'] ?? '2 hours ago',
            'timeToFull' => $vehicleData['time_to_full'] ?? '2h 15m',
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * Show trip history page
     */
    public function tripHistory()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $vehicleData = $this->getVehicleData();

        return view('pages.trip-history', [
            'title' => 'Trip History',
            'user' => Auth::user(),
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
            ],
            'trips' => $this->getAllTrips(),
            'stats' => $this->getTripStats(),
            'totalTrips' => count($this->getAllTrips()),
            'totalDistance' => array_sum(array_column($this->getAllTrips(), 'distance')),
            'avgEfficiency' => $this->getTripStats()['avgEfficiency'],
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * Show notifications page
     */
    public function notifications()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $vehicleData = $this->getVehicleData();

        return view('pages.notifications', [
            'title' => 'Notifications',
            'user' => Auth::user(),
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
            ],
            'notifications' => $this->getAllNotifications(),
            'unreadCount' => $this->getUnreadNotificationsCount(),
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * Show settings page
     */
    public function settings()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $vehicleData = $this->getVehicleData();

        return view('pages.settings', [
            'title' => 'Settings',
            'user' => Auth::user(),
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
                'vin' => $vehicleData['vin'] ?? '5YJ3E1EAXPF123456',
                'year' => $vehicleData['year'] ?? 2023,
                'color' => $vehicleData['color'] ?? 'Midnight Silver',
            ],
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * Show profile page
     */
    public function profile()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $vehicleData = $this->getVehicleData();

        return view('pages.profile', [
            'title' => 'My Profile',
            'user' => $user,
            'vehicle' => [
                'name' => $vehicleData['name'] ?? 'My EV',
                'model' => $vehicleData['model'] ?? 'Tesla Model 3',
            ],
            'memberSince' => $user->created_at->format('M Y'),
            'totalTrips' => count($this->getAllTrips()),
            'totalDistance' => array_sum(array_column($this->getAllTrips(), 'distance')),
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * API endpoint for dashboard data (AJAX updates)
     */
    public function getDashboardData(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $vehicleData = $this->getVehicleData();

        // Return JSON data for AJAX updates
        return response()->json([
            'batteryLevel' => $vehicleData['battery_level'] ?? rand(70, 100),
            'estimatedRange' => $vehicleData['estimated_range'] ?? rand(200, 320),
            'chargingStatus' => $vehicleData['charging_status'] ?? 'not_charging',
            'vehicleLocation' => [
                'lat' => $vehicleData['latitude'] ?? 51.505,
                'lng' => $vehicleData['longitude'] ?? -0.09,
                'address' => $vehicleData['location'] ?? 'London, UK'
            ],
            'vehicleHealth' => 'excellent',
            'outsideTemp' => $vehicleData['outside_temp'] ?? rand(15, 30),
            'currentSpeed' => $vehicleData['speed'] ?? 0,
            'lastUpdated' => now()->toIso8601String(),
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
        ]);
    }

    /**
     * API endpoint for charging control
     */
    public function toggleCharging(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'charging' => 'required|boolean'
        ]);

        // In a real app, this would call your vehicle API
        $success = true; // Mock success

        return response()->json([
            'success' => $success,
            'charging' => $request->charging,
            'message' => $request->charging ? 'Charging started' : 'Charging stopped',
            'batteryLevel' => $request->charging ? 85 : 78, // Mock updated battery level
            'estimatedRange' => $request->charging ? 265 : 245, // Mock updated range
        ]);
    }

    /**
     * Get vehicle data (mock data for now)
     */
    private function getVehicleData()
    {
        return [
            'name' => 'My EV',
            'model' => 'Tesla Model 3',
            'battery_level' => 78,
            'estimated_range' => 245,
            'max_range' => 320,
            'charging_status' => 'not_charging',
            'next_service' => now()->addDays(45)->format('M j, Y'),
            'latitude' => 51.505,
            'longitude' => -0.09,
            'location' => 'London, UK',
            'speed' => 0,
            'outside_temp' => 22,
            'battery_health' => 'Excellent',
            'last_charged' => '2 hours ago',
            'time_to_full' => '2h 15m',
            'vin' => '5YJ3E1EAXPF123456',
            'year' => 2023,
            'color' => 'Midnight Silver',
        ];
    }

    /**
     * Get unread notifications count
     */
    private function getUnreadNotificationsCount()
    {
        try {
            // Try to get actual count from database
            return Auth::check() ? Auth::user()->unreadNotifications()->count() : 0;
        } catch (\Exception $e) {
            // Fallback to mock count if notifications table doesn't exist
            return 2;
        }
    }

    /**
     * Helper: Get recent trips data
     */
    private function getRecentTrips()
    {
        return [
            [
                'id' => 1,
                'type' => 'work',
                'destination' => 'Office',
                'date' => now()->subDays(1)->format('M j'),
                'time' => '08:30 AM',
                'distance' => 15,
                'efficiency' => 0.18,
                'duration' => '25 min',
                'energy_used' => 2.7,
                'start_location' => 'Home',
                'end_location' => 'Office',
            ],
            [
                'id' => 2,
                'type' => 'shopping',
                'destination' => 'Shopping Mall',
                'date' => now()->subDays(2)->format('M j'),
                'time' => '03:15 PM',
                'distance' => 8,
                'efficiency' => 0.21,
                'duration' => '15 min',
                'energy_used' => 1.7,
                'start_location' => 'Office',
                'end_location' => 'Mall',
            ],
            [
                'id' => 3,
                'type' => 'leisure',
                'destination' => 'Central Park',
                'date' => now()->subDays(3)->format('M j'),
                'time' => '11:00 AM',
                'distance' => 12,
                'efficiency' => 0.19,
                'duration' => '20 min',
                'energy_used' => 2.3,
                'start_location' => 'Home',
                'end_location' => 'Park',
            ],
        ];
    }

    /**
     * Helper: Get recent notifications
     */
    private function getRecentNotifications()
    {
        return [
            [
                'id' => 1,
                'title' => 'Battery Fully Charged',
                'message' => 'Your vehicle reached 100% charge overnight',
                'time_ago' => '2 hours ago',
                'unread' => false,
                'icon' => 'battery-full',
                'type' => 'charging',
            ],
            [
                'id' => 2,
                'title' => 'Service Due Soon',
                'message' => 'Next maintenance service in 45 days',
                'time_ago' => '1 day ago',
                'unread' => true,
                'icon' => 'wrench',
                'type' => 'maintenance',
            ],
            [
                'id' => 3,
                'title' => 'Software Update Available',
                'message' => 'New EV firmware version 2.5.1 ready to install',
                'time_ago' => '3 days ago',
                'unread' => false,
                'icon' => 'download',
                'type' => 'update',
            ],
        ];
    }

    /**
     * Helper: Get charging stations data
     */
    private function getChargingStations()
    {
        return [
            [
                'id' => 1,
                'name' => 'Supercharger Station A',
                'address' => '123 Electric Avenue, London W1',
                'distance' => '2.3 km',
                'available' => 4,
                'total' => 6,
                'type' => 'fast',
                'rate' => '£0.35/kWh',
                'power' => '150 kW',
                'latitude' => 51.51,
                'longitude' => -0.08,
                'rating' => 4.5,
                'open_24_7' => true,
            ],
            [
                'id' => 2,
                'name' => 'Urban Charge Point B',
                'address' => '456 Power Street, London EC2',
                'distance' => '3.7 km',
                'available' => 2,
                'total' => 4,
                'type' => 'standard',
                'rate' => '£0.28/kWh',
                'power' => '50 kW',
                'latitude' => 51.50,
                'longitude' => -0.10,
                'rating' => 4.2,
                'open_24_7' => false,
            ],
            [
                'id' => 3,
                'name' => 'Green Energy Hub',
                'address' => '789 Renewable Road, London NW1',
                'distance' => '5.1 km',
                'available' => 6,
                'total' => 8,
                'type' => 'fast',
                'rate' => '£0.32/kWh',
                'power' => '120 kW',
                'latitude' => 51.495,
                'longitude' => -0.095,
                'rating' => 4.7,
                'open_24_7' => true,
            ],
        ];
    }

    /**
     * Helper: Get charging history
     */
    private function getChargingHistory()
    {
        return [
            [
                'date' => 'Today',
                'time' => '02:00 AM - 04:15 AM',
                'duration' => '2h 15m',
                'energy' => '45 kWh',
                'cost' => '£12.60',
                'location' => 'Home Charger',
                'type' => 'AC',
                'start_level' => 20,
                'end_level' => 100,
            ],
            [
                'date' => 'Yesterday',
                'time' => '10:30 PM - 12:15 AM',
                'duration' => '1h 45m',
                'energy' => '32 kWh',
                'cost' => '£8.96',
                'location' => 'Home Charger',
                'type' => 'AC',
                'start_level' => 30,
                'end_level' => 95,
            ],
            [
                'date' => 'Jan 16',
                'time' => '03:00 PM - 06:00 PM',
                'duration' => '3h 00m',
                'energy' => '58 kWh',
                'cost' => '£16.24',
                'location' => 'Supercharger Station',
                'type' => 'DC Fast',
                'start_level' => 15,
                'end_level' => 100,
            ],
        ];
    }

    /**
     * Helper: Get all trips
     */
    private function getAllTrips()
    {
        return array_merge(
            $this->getRecentTrips(),
            [
                [
                    'id' => 4,
                    'type' => 'work',
                    'destination' => 'Client Office',
                    'date' => now()->subDays(4)->format('M j'),
                    'time' => '10:00 AM',
                    'distance' => 22,
                    'efficiency' => 0.20,
                    'duration' => '35 min',
                    'energy_used' => 4.4,
                    'start_location' => 'Home',
                    'end_location' => 'Client Office',
                ],
                [
                    'id' => 5,
                    'type' => 'family',
                    'destination' => 'Grandparents',
                    'date' => now()->subDays(5)->format('M j'),
                    'time' => '02:00 PM',
                    'distance' => 45,
                    'efficiency' => 0.22,
                    'duration' => '55 min',
                    'energy_used' => 9.9,
                    'start_location' => 'Home',
                    'end_location' => 'Grandparents',
                ],
                [
                    'id' => 6,
                    'type' => 'leisure',
                    'destination' => 'Beach',
                    'date' => now()->subDays(7)->format('M j'),
                    'time' => '09:30 AM',
                    'distance' => 60,
                    'efficiency' => 0.23,
                    'duration' => '1h 10min',
                    'energy_used' => 13.8,
                    'start_location' => 'Home',
                    'end_location' => 'Beach',
                ],
            ]
        );
    }

    /**
     * Helper: Get trip statistics
     */
    private function getTripStats()
    {
        $allTrips = $this->getAllTrips();
        $totalDistance = array_sum(array_column($allTrips, 'distance'));
        $totalEnergy = array_sum(array_column($allTrips, 'energy_used'));

        return [
            'totalTrips' => count($allTrips),
            'totalDistance' => $totalDistance,
            'totalEnergy' => round($totalEnergy, 1),
            'avgEfficiency' => 0.19,
            'totalChargingCost' => '£58.40',
            'co2Saved' => '45 kg',
            'avgSpeed' => '42 km/h',
            'favoriteDestination' => 'Office',
            'mostEfficientTrip' => 'Shopping Mall (0.21 kWh/km)',
            'longestTrip' => 'Beach (60 km)',
        ];
    }

    /**
     * Helper: Get all notifications
     */
    private function getAllNotifications()
    {
        return array_merge(
            $this->getRecentNotifications(),
            [
                [
                    'id' => 4,
                    'title' => 'Range Alert',
                    'message' => 'Estimated range below 50km, consider charging soon',
                    'time_ago' => '5 days ago',
                    'unread' => false,
                    'icon' => 'exclamation-triangle',
                    'type' => 'alert',
                ],
                [
                    'id' => 5,
                    'title' => 'Monthly Report',
                    'message' => 'Your January driving report is ready to view',
                    'time_ago' => '1 week ago',
                    'unread' => false,
                    'icon' => 'chart-bar',
                    'type' => 'report',
                ],
                [
                    'id' => 6,
                    'title' => 'Charging Complete',
                    'message' => 'Vehicle charging completed at Supercharger Station',
                    'time_ago' => '2 weeks ago',
                    'unread' => false,
                    'icon' => 'plug',
                    'type' => 'charging',
                ],
            ]
        );
    }
}
