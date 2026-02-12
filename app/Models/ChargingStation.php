<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChargingStation extends Model
{
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'total_ports',
        'available_ports',
        'power_kw',
        'status',
    ];
}
