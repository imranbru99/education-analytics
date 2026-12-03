<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationAnalyticsDiary extends Model
{
    protected $table = 'b0358_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'severity', 'public_flag', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
