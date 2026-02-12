use App\Models\ChargingStation;

public function run()
{
    ChargingStation::create([
        'name' => 'EV Station - City Center',
        'latitude' => 27.7172,
        'longitude' => 85.3240,
        'total_ports' => 6,
        'available_ports' => 4,
        'power_kw' => 50,
        'status' => 'active',
    ]);

    ChargingStation::create([
        'name' => 'EV Station - Highway',
        'latitude' => 27.6700,
        'longitude' => 85.3100,
        'total_ports' => 8,
        'available_ports' => 6,
        'power_kw' => 120,
        'status' => 'active',
    ]);
}
