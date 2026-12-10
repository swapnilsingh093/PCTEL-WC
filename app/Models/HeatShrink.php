<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeatShrink extends Model
{
    use HasFactory;

    protected $fillable = ['part','cost'];

    public function cabletypes(){
        return $this->hasMany(Cable::class,'heat_shrink_id');
    }
}
