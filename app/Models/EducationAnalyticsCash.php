<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationAnalyticsCash extends Model
{
    protected $table = 'b0358_cash';

    protected $fillable = ['currency_code', 'due_on', 'net_amount', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
