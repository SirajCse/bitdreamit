<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageGallery extends Model
{
	use HasFactory;
    protected $table = 'image_galleries';
    protected $fillable = ['image','title','cat_id','status'];

    public function category(){
        return $this->belongsTo('App\Models\ImageGalleryCategory','cat_id');
    }

    public function image()
    {
        return url('/').$this->image;
    }

    public function thumb()
    {
        return url('/').pathinfo("$this->image",PATHINFO_DIRNAME).'/thumbs/'.pathinfo("$this->image",PATHINFO_FILENAME).'.'.pathinfo("$this->image",PATHINFO_EXTENSION);
    }
}
