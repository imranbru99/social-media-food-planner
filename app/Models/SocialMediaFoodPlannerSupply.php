<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaFoodPlannerSupply extends Model
{
    protected $table = 'b0121_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'next_delivery', 'preferred', 'warehouse_name', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
