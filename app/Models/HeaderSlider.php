<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeaderSlider extends Model
{
	use HasFactory;
    protected $table = 'header_sliders';
    protected $fillable = ['title','subtitle','description','btn_01_status','btn_01_text','btn_01_url','image','video_btn_status','video_btn_text','video_btn_url',];


    public function image()
    {
        return url('/').$this->image;
    }
    public function thumb()
    {
        return url('/').pathinfo("$this->image",PATHINFO_DIRNAME).'/thumbs/'.pathinfo("$this->image",PATHINFO_FILENAME).'.'.pathinfo("$this->image",PATHINFO_EXTENSION);

    }
}
