class EVDashboard {
    constructor() {
        this.initializeMap();
        this.setupEventListeners();
        this.updateLiveTime();
        this.refreshData();
    }

    initializeMap() {
        // Initialize Leaflet map
        this.map = L.map('liveMap').setView([51.505, -0.09], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(this.map);

        // Add vehicle marker
        this.vehicleMarker = L.marker([51.505, -0.09])
            .addTo(this.map)
            .bindPopup('Your EV Location')
            .openPopup();

        // Add charging station markers
        this.addChargingStations();
    }

    addChargingStations() {
        const stations = [
            { lat: 51.51, lng: -0.08, name: 'Fast Charge Station A' },
            { lat: 51.50, lng: -0.10, name: 'Supercharger B' },
            { lat: 51.495, lng: -0.095, name: 'Urban Charge C' }
        ];

        stations.forEach(station => {
            L.marker([station.lat, station.lng])
                .addTo(this.map)
                .bindPopup(`<b>${station.name}</b><br>Available: 4/6`)
                .setIcon(L.icon({
                    iconUrl: '/images/charging-icon.png',
                    iconSize: [32, 32]
                }));
        });
    }

    setupEventListeners() {
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
        });

        // Refresh data button
        document.getElementById('refreshData').addEventListener('click', () => {
            this.refreshData();
            this.showToast('Data refreshed successfully');
        });

        // Quick action buttons
        document.getElementById('findChargingStation').addEventListener('click', () => {
            this.map.setView([51.51, -0.08], 14);
            this.showToast('Showing nearest charging stations');
        });

        document.getElementById('chargeControl').addEventListener('click', (e) => {
            const isCharging = e.currentTarget.dataset.charging === 'true';
            this.toggleCharging(!isCharging);
        });

        // Fullscreen toggle
        document.getElementById('fullscreenToggle').addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }
        });
    }

    async refreshData() {
        try {
            const response = await fetch('/api/dashboard-data');
            const data = await response.json();

            // Update UI with new data
            this.updateVehicleLocation(data.vehicleLocation);
            this.updateBatteryStatus(data.batteryLevel, data.estimatedRange);
            this.updateChargingStatus(data.chargingStatus);
        } catch (error) {
            console.error('Failed to refresh data:', error);
        }
    }

    updateVehicleLocation(location) {
        const { lat, lng } = location;
        this.vehicleMarker.setLatLng([lat, lng]);
        this.map.setView([lat, lng], 13);
    }

    updateBatteryStatus(level, range) {
        document.querySelector('.battery-level').textContent = `${level}%`;
        document.querySelector('.estimated-range').textContent = `${range} km`;

        // Update progress bars
        const batteryProgress = document.querySelector('.battery-progress');
        if (batteryProgress) {
            batteryProgress.style.width = `${level}%`;
        }
    }

    toggleCharging(startCharging) {
        // Send API request to control charging
        fetch('/api/vehicle/charging', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ charging: startCharging })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const button = document.getElementById('chargeControl');
                const icon = button.querySelector('.action-icon');
                const title = button.querySelector('h3');

                if (startCharging) {
                    button.dataset.charging = 'true';
                    icon.classList.add('active');
                    title.textContent = 'Stop Charging';
                    this.showToast('Charging started');
                } else {
                    button.dataset.charging = 'false';
                    icon.classList.remove('active');
                    title.textContent = 'Start Charging';
                    this.showToast('Charging stopped');
                }
            }
        });
    }

    updateLiveTime() {
        setInterval(() => {
            const now = new Date();
            document.getElementById('current-time').textContent =
                now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }, 1000);
    }

    showToast(message) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--ev-dark);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        `;

        document.body.appendChild(toast);

        // Remove toast after 3 seconds
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new EVDashboard();
});
