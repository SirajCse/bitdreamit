<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class ContactInfoItem extends Model
{
	use HasFactory;
    protected $table = 'contact_info_items';
    protected $fillable = [ 'title','icon','description'];
}
