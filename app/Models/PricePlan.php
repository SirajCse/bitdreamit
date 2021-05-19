<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricePlan extends Model
{
	use HasFactory;
    protected $table = 'price_plans';
    protected $fillable = ['service_title','status','feature','price','note','title','info'];

   /* public function category(){
        return $this->belongsTo('App\Models\PricePlanCategory','categories_id');
    }*/
}
