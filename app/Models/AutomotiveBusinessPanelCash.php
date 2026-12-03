<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomotiveBusinessPanelCash extends Model
{
    protected $table = 'b0775_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'issued_on', 'due_on', 'method_name'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date'];
}
