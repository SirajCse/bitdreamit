<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
	use HasFactory;
    protected $table = 'services';

    protected $fillable = ['title','subtitle','slug','status','feature','image','icon','order','benefits','faqs','excerpt','description','meta_tags','meta_description'];

    /*public function category(){
        return $this->belongsTo('App\Models\ServiceCategory','categories_id');
    }
    public function faq(){
        return $this->belongsTo('App\Models\Faq','faqs_id');
    }*/
    public function setSlugAttribute($value) {

        if (static::whereSlug($slug = $value)->where('id', '!=', $this->id)->exists()) {
            $slug = $this->incrementSlug($slug);
        }
        $this->attributes['slug'] = $slug;
    }

    public function incrementSlug($slug) {
        $original = $slug;
        $count = 2;
        while (static::whereSlug($slug)->exists()) {
            $slug = "{$original}-" . $count++;
        }
        return $slug;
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
