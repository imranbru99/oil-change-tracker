<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilChangeTrackerCrew extends Model
{
    protected $table = 'b0777_crew';

    protected $fillable = ['phone_no', 'hired_on', 'station_name', 'overtime_ok', 'emergency_name', 'shift_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
