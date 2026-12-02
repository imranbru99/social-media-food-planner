<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaFoodPlannerDiary extends Model
{
    protected $table = 'b0121_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'severity', 'witness_name', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
