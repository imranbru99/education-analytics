<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationAnalyticsRecord extends Model
{
    protected $table = 'b0358_record';

    protected $fillable = ['student_code', 'course_name', 'fee_balance', 'balance_due', 'condition_note', 'renewal_on'];

    protected $casts = ['fee_balance' => 'decimal:2', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
