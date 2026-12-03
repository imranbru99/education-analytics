<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationAnalyticsCrew extends Model
{
    protected $table = 'b0358_crew';

    protected $fillable = ['phone_no', 'hours_week', 'skill_name', 'review_on', 'badge_code', 'hourly_rate'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
