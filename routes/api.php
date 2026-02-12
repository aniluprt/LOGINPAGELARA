use App\Http\Controllers\Api\ChargingStationController;

Route::get('/charging-stations', [ChargingStationController::class, 'index']);
