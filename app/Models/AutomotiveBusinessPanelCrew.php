<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomotiveBusinessPanelCrew extends Model
{
    protected $table = 'b0775_crew';

    protected $fillable = ['phone_no', 'hired_on', 'active_crew', 'skill_name', 'review_on', 'shift_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
