<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilChangeTrackerCash extends Model
{
    protected $table = 'b0777_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'approved_flag', 'issued_on', 'due_on'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date'];
}
