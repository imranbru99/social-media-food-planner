<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMediaFoodPlannerCash extends Model
{
    protected $table = 'b0121_cash';

    protected $fillable = ['money_title', 'net_amount', 'tax_amount', 'reference_code', 'receipt_sent', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
