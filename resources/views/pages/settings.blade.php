{{-- Example: resources/views/pages/live-map.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="page-container">
        <div class="page-header">
            <h1><i class="fas fa-map-marked-alt"></i> Live Vehicle Map</h1>
            <p class="page-description">Real-time tracking of your vehicle location</p>
        </div>

        <div class="page-content">
            <div class="card">
                <div class="card-body">
                    <h3>Map Coming Soon</h3>
                    <p>This page will show a detailed live map of your vehicle's location.</p>
                    <p>Features to be implemented:</p>
                    <ul>
                        <li>Real-time GPS tracking</li>
                        <li>Charging station locations</li>
                        <li>Trip routing</li>
                        <li>Traffic information</li>
                    </ul>
                    <div class="mock-map"
                        style="height: 400px; background: #1e293b; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #64748b; margin-top: 20px;">
                        <div style="text-align: center;">
                            <i class="fas fa-map" style="font-size: 3rem; margin-bottom: 10px;"></i>
                            <p>Interactive Map Here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
