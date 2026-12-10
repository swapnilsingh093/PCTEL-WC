<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    use HasFactory;

    protected $fillable = ['name','description'];

    public function connectors(){
        return $this->hasMany(Connector::class,'series_id');
    }
}
