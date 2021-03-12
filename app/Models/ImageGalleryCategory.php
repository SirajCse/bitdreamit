<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageGalleryCategory extends Model
{
	use HasFactory;
    protected $table = 'image_gallery_categories';
    protected $fillable = ['title','status'];
    public function images()
    {
        return $this->HasMany(ImageGallery::class, 'cat_id', 'id');
    }
}
