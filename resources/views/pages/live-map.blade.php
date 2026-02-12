<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Map</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        #map {
            height: 600px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .live-map-container {
            padding: 20px;
        }

        .map-controls {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .refresh-btn,
        .track-btn {
            padding: 8px 16px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .refresh-btn:hover,
        .track-btn:hover {
            background: #45a049;
        }

        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 5px;
            background: #ff4444;
            animation: pulse 2s infinite;
        }

        .status-indicator.live {
            background: #44ff44;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <div class="live-map-container">
        <div class="map-controls">
            <button id="refreshBtn" class="refresh-btn">🔄 Refresh Locations</button>
            <button id="trackBtn" class="track-btn">📍 Track My Location</button>
            <span id="lastUpdate">Last update: Never</span>
            <span id="liveStatus"><span class="status-indicator"></span> Live</span>
        </div>
        <div id="map"></div>

        <div id="locationList" style="margin-top: 20px;">
            <h3>Live Locations</h3>
            <div id="locationsContainer"></div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // Initialize map
        var map = L.map('map').setView([51.505, -0.09], 13);

        // Add tile layer
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);

        // Variables to store markers and user location
        var markers = {};
        var userMarker = null;
        var userCircle = null;

        // Load initial locations
        loadLiveLocations();

        // Refresh button click handler
        document.getElementById('refreshBtn').addEventListener('click', function() {
            loadLiveLocations();
        });

        // Track location button click handler
        document.getElementById('trackBtn').addEventListener('click', function() {
            trackUserLocation();
        });

        // Function to load live locations
        function loadLiveLocations() {
            fetch('live-map-data.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateLocations(data.locations);
                        updateStatus(data.timestamp);
                    }
                })
                .catch(error => {
                    console.error('Error fetching locations:', error);
                });
        }

        // Function to update markers on map
        function updateLocations(locations) {
            // Clear existing markers except user's marker
            for (var id in markers) {
                if (markers[id] !== userMarker) {
                    map.removeLayer(markers[id]);
                    delete markers[id];
                }
            }

            // Add new markers
            locations.forEach(function(location) {
                if (!markers[location.id]) {
                    var marker = L.marker([location.latitude, location.longitude])
                        .addTo(map)
                        .bindPopup(`
                            <strong>${location.name || 'Location'}</strong><br>
                            ${location.description || ''}<br>
                            <small>Updated: ${location.updated_at}</small>
                        `);

                    markers[location.id] = marker;
                }
            });

            // Update locations list
            updateLocationsList(locations);
        }

        // Function to update the locations list
        function updateLocationsList(locations) {
            var container = document.getElementById('locationsContainer');
            var html = '';

            if (locations.length === 0) {
                html = '<p>No live locations available</p>';
            } else {
                html = '<ul>';
                locations.forEach(function(location) {
                    html += `
                        <li>
                            <strong>${location.name || 'Unknown'}</strong> -
                            Lat: ${location.latitude}, Lng: ${location.longitude}
                            <br><small>Last seen: ${location.updated_at}</small>
                        </li>
                    `;
                });
                html += '</ul>';
            }

            container.innerHTML = html;
        }

        // Function to update status
        function updateStatus(timestamp) {
            var now = new Date();
            var updateTime = new Date(timestamp);
            var diff = Math.floor((now - updateTime) / 1000);

            var statusText = `Last update: ${timestamp}`;
            if (diff < 60) {
                statusText = `Last update: ${diff} seconds ago`;
            } else if (diff < 3600) {
                statusText = `Last update: ${Math.floor(diff/60)} minutes ago`;
            }

            document.getElementById('lastUpdate').textContent = statusText;

            // Update live status indicator
            var indicator = document.querySelector('.status-indicator');
            if (diff < 30) { // Updated in last 30 seconds
                indicator.classList.add('live');
            } else {
                indicator.classList.remove('live');
            }
        }

        // Function to track user's location
        function trackUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;

                        // Remove previous user marker
                        if (userMarker) {
                            map.removeLayer(userMarker);
                        }
                        if (userCircle) {
                            map.removeLayer(userCircle);
                        }

                        // Add new user marker
                        userMarker = L.marker([lat, lng], {
                                icon: L.divIcon({
                                    className: 'user-location-icon',
                                    html: '📍',
                                    iconSize: [30, 30]
                                })
                            }).addTo(map)
                            .bindPopup('Your current location').openPopup();

                        // Add accuracy circle
                        userCircle = L.circle([lat, lng], {
                            color: 'blue',
                            fillColor: '#30f',
                            fillOpacity: 0.1,
                            radius: position.coords.accuracy
                        }).addTo(map);

                        // Center map on user's location
                        map.setView([lat, lng], 15);

                        // Add user location to markers object
                        markers['user'] = userMarker;
                    },
                    function(error) {
                        alert('Unable to get your location: ' + error.message);
                    }, {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 0
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser');
            }
        }

        // Auto-refresh every 30 seconds
        setInterval(loadLiveLocations, 30000);
    </script>
</body>

</html>
