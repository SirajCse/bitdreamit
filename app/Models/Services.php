<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
	use HasFactory;
    protected $table = 'services';

    protected $fillable = ['title','slug','status','feature','image','order','categories_id','faqs_id','excerpt','description','meta_tags','meta_description'];

    public function category(){
        return $this->belongsTo('App\Models\ServiceCategory','categories_id');
    }
    public function faq(){
        return $this->belongsTo('App\Models\Faq','faqs_id');
    }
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

        /*
         * $path = $image; //this is the image path
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        */
        /*$fp = pathinfo($this->image);
        return url('/').$fp['dirname'].'/thumbs/'.$fp['filename'].'.'.$fp['extension'];*/
        /*$fp = pathinfo($this->image);
        return 'data:image/' . $fp['extension'] . ';base64,' . base64_encode(file_get_contents(url('/').$this->image));*/
    }




}
