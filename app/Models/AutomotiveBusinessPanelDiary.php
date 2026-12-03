<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomotiveBusinessPanelDiary extends Model
{
    protected $table = 'b0775_diary';

    protected $fillable = ['location_name', 'witness_name', 'minutes_spent', 'cost_impact', 'public_flag', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
