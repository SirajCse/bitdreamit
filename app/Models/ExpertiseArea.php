<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpertiseArea extends Model
{
    use HasFactory;
    protected $table='expertise_areas';
    protected  $fillable = ['name','status','slug','description'];
}
