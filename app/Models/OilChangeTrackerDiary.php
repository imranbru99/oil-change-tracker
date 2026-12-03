<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilChangeTrackerDiary extends Model
{
    protected $table = 'b0777_diary';

    protected $fillable = ['witness_name', 'cost_impact', 'happened_at', 'follow_up_on', 'closed_flag', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
