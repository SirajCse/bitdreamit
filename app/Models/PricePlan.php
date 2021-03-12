<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricePlan extends Model
{
	use HasFactory;
    protected $table = 'price_plans';
    protected $fillable = ['title','price','type','status','feature','categories_id'];

    public function category(){
        return $this->belongsTo('App\Models\PricePlanCategory','categories_id');
    }
}
