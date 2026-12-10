<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigurationSummary extends Model
{
    use HasFactory;

    protected $table = 'configuration_summaries';

    protected $fillable = ['unique_id','part_number','series_left_id','connector_left_id','cable_type_id','cable_id','series_right_id','connector_right_id','cable_length','measurement_unit','product_qty','price','cable_raw_length'];

    public function left_series(){
        return $this->belongsTo(Series::class,'series_left_id');
    }
    public function left_connector(){
        return $this->belongsTo(Connector::class,'connector_left_id');
    }
    public function cableType(){
        return $this->belongsTo(CableType::class,'cable_type_id');
    }
    public function right_series(){
        return $this->belongsTo(Series::class,'series_right_id');
    }
    public function right_connector(){
        return $this->belongsTo(Connector::class,'connector_right_id');
    }
}
