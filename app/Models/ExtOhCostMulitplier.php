<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtOhCostMulitplier extends Model
{
    use HasFactory;
    
    protected $table = 'ext_oh_cost_multipliers';

    protected $fillable = ['cost_multiplier','name','key','value','multiplier'];
}
