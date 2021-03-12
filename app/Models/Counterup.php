<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counterup extends Model
{
	use HasFactory;
    protected $table = 'counterups';
    protected $fillable = ['icon','number','title','extra_text'];
}
