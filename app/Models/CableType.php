<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CableType extends Model
{
    // use HasFactory;
    protected $fillable = [
        'name','part','code','description','image','price','heat_shrink_id','250_uph','140_uph','50_uph'
    ];

    public function heatshrink(){
        return $this->belongsTo(HeatShrink::class,'heat_shrink_id');
    }

    public function connectors(){
        return $this->belongsToMany(Connector::class,'connector_cableType')
                    ->withPivot('id','part','on_hand','cable_size','connector_part_image')
                    ->withTimestamps();
    }
}