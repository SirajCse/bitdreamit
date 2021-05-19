<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
	use HasFactory;
    protected $table = 'service_categories';
    protected $fillable = ['name','image','slug','status','feature'];

    /*public function services()
    {
        return $this->HasMany(Services::class, 'categories_id', 'id');
    }*/

    public function image()
    {
        return url('/').$this->image;
    }
    public function thumb()
    {
        return url('/').pathinfo("$this->image",PATHINFO_DIRNAME).'/thumbs/'.pathinfo("$this->image",PATHINFO_FILENAME).'.'.pathinfo("$this->image",PATHINFO_EXTENSION);
    }
}
