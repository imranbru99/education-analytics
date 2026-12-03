<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationAnalyticsParty extends Model
{
    protected $table = 'b0358_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'owner_name', 'renewal_on'];

    protected $casts = ['enrolled_on' => 'date', 'renewal_on' => 'date'];
}
