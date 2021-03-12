<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $data)
 * @method static findOrFail($id)
 */
class Menu extends Model
{
	use HasFactory;
    protected $table = 'menus';
    protected $fillable = ['title','content','status'];
}
