<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaFoodPlannerParty extends Model
{
    protected $table = 'b0121_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'external_ref', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
