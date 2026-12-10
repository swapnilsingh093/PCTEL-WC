<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connector extends Model
{
    use HasFactory;

    protected $fillable = ['name','code','series_id'];

    public function series(){
        return $this->belongsTo(Series::class,'series_id');
    }
    public function cableTypes(){
        return $this->belongsToMany(CableType::class,'connector_cableType')
                    ->withPivot('id','part','on_hand','cable_size','price','uph','connector_part_image')
                    ->withTimestamps();
    }
}
