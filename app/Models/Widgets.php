<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Widgets extends Model
{
	use HasFactory;
    protected $table = 'widgets';
    protected $fillable = ['admin_render_function','widget_area','widget_order','frontend_render_function','widget_name','widget_content'];
}
