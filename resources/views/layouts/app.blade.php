<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>EV Dashboard - {{ config('app.name', 'EV Manager') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Your Custom CSS -->
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">


    <style>
        /* Add any login page specific styles here if needed */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
    </style>
</head>

<body>
    @auth
        <!-- Dashboard Layout for Authenticated Users -->
        <div class="dashboard-container">
            <!-- Sidebar Navigation -->
            @include('components.sidebar')

            <!-- Main Content Area -->
            <div class="main-content">
                <!-- Top Header -->
                @include('components.header')

                <!-- Main Content -->
                <main class="dashboard-main">
                    @yield('content')
                </main>

                <!-- Footer (Optional) -->
                @if (View::hasSection('footer'))
                    @yield('footer')
                @else
                    <footer class="dashboard-footer">
                        <p>&copy; {{ date('Y') }} EV App. All rights reserved.</p>
                    </footer>
                @endif
            </div>
        </div>
    @else
        <!-- Layout for Non-Authenticated Pages (Login/Register) -->
        <div class="auth-container">
            @yield('auth-content')
        </div>
    @endauth

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Your Custom JavaScript -->
    <script src="{{ asset('js/dashboard.js') }}" defer></script>

    <!-- Additional Scripts -->
    @yield('scripts')
</body>

</html>
