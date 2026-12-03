<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilChangeTrackerRecord extends Model
{
    protected $table = 'b0777_record';

    protected $fillable = ['job_card', 'plate_no', 'priority_band', 'channel_name', 'window_end', 'sequence_no'];

    protected $casts = ['window_end' => 'datetime'];
}
