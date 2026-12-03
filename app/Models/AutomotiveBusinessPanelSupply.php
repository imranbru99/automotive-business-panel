<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomotiveBusinessPanelSupply extends Model
{
    protected $table = 'b0775_supply';

    protected $fillable = ['sku_code', 'last_cost', 'next_delivery', 'min_order', 'quality_ok', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
