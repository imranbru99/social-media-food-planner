<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaFoodPlannerCrew extends Model
{
    protected $table = 'b0121_crew';

    protected $fillable = ['crew_name', 'phone_no', 'active_crew', 'station_name', 'crew_note', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
