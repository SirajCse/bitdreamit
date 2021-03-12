<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class PricePlanCategory extends Model
{
	use HasFactory;
    protected $table = 'price_plan_categories';
    protected $fillable = ['name','status','slug'];
}
