<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationAnalyticsSupply extends Model
{
    protected $table = 'b0358_supply';

    protected $fillable = ['warehouse_name', 'currency_code', 'pack_qty', 'last_cost', 'min_order', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
