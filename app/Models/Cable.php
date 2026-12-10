<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cable extends Model
{
    // use HasFactory;

    protected $fillable = [
        'part', 'description', 'image','cable_type_id'
    ];

    public function cable_type()
    {
        return $this->belongsTo(CableType::class,'cable_type_id');
    }

}

