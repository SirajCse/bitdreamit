<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeyFeatures extends Model
{
	use HasFactory;
    protected $table = 'key_features';

    protected $fillable = ['title','icon','description'];
}
