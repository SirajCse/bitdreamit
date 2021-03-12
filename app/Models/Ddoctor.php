<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ddoctor extends Model
{
    use HasFactory;
    protected $table = 'ddoctors';
    protected $fillable = ['name','slug','designation','department_id','profile_image','image','short_description','description','status','social_media','schedule','day','time','saturday','sunday','monday','tuesday','wednesday','thursday','friday','meta_tags','meta_description','feature','degree','area_of_expertise','office','gender'];

    public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }

    public function image()
    {
        return url('/').$this->profile_image;
    }
    public function thumb()
    {
        return url('/').pathinfo("$this->profile_image",PATHINFO_DIRNAME).'/thumbs/'.pathinfo("$this->profile_image",PATHINFO_FILENAME).'.'.pathinfo("$this->profile_image",PATHINFO_EXTENSION);
    }

    public function expertiseArea(){
        return $this->belongsTo(Department::class,'area_of_expertise');
    }

    public function degree(){
        return $this->belongsTo(Department::class,'degree');
    }
}
