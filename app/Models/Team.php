<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;
    protected $table = 'teams';
    protected $fillable = ['name','slug','designation','profile_image','image','short_description','description','status','social_media','meta_tags','meta_description','feature','degree','area_of_expertise','office','gender'];

    public function image()
    {
        return url('/').$this->profile_image;
    }
    public function thumb()
    {
        return url('/').pathinfo("$this->profile_image",PATHINFO_DIRNAME).'/thumbs/'.pathinfo("$this->profile_image",PATHINFO_FILENAME).'.'.pathinfo("$this->profile_image",PATHINFO_EXTENSION);
    }
}
