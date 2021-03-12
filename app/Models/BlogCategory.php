<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
	use HasFactory;
    protected $table ='blog_categories';
    protected $fillable = ['name','status','slug','image'];

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'blog_categories_id', 'id');
    }

    public function image()
    {
        return url().$this->image;
    }
    public function thumb()
    {
        $fp = pathinfo($this->image);
        return url('/').$fp['dirname'].'/thumbs/'.$fp['filename'].'.'.$fp['extension'];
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
}
