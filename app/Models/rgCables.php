<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rgCables extends Model
{
    use HasFactory;
    protected $fillable = [
      'connector', 'family', 'cable_size', 'hh', 'ampheonal', 'times_microwave', 'rosenberger', 'other'  
    ];
}
