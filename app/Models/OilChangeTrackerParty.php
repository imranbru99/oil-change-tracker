<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilChangeTrackerParty extends Model
{
    protected $table = 'b0777_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'quantity_count', 'window_start', 'approved_flag'];

    protected $casts = ['window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
