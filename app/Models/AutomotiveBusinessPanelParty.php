<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomotiveBusinessPanelParty extends Model
{
    protected $table = 'b0775_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'location_name', 'external_ref', 'condition_note'];

    protected $casts = [];
}
