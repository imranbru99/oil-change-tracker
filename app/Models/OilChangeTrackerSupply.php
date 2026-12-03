<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilChangeTrackerSupply extends Model
{
    protected $table = 'b0777_supply';

    protected $fillable = ['sku_code', 'last_cost', 'preferred', 'contact_name', 'min_order', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
