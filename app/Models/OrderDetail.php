<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;
    protected $table = "order_details";

    protected $fillable = ['first_name','last_name','company_name','user_email','phone_number','configuration_summary_id'];

    public function configuration_summary(){
        return $this->belongsTo(ConfigurationSummary::class,'configuration_summary_id');
    }
}
