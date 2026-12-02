<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaFoodPlannerRecord extends Model
{
    protected $table = 'b0121_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'quantity_count', 'window_start', 'condition_note'];

    protected $casts = ['window_start' => 'datetime'];
}
