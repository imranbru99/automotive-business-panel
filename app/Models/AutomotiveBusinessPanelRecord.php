<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomotiveBusinessPanelRecord extends Model
{
    protected $table = 'b0775_record';

    protected $fillable = ['job_card', 'plate_no', 'priority_band', 'channel_name', 'money_amount', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
