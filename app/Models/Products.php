<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
	use HasFactory;
    protected $table = 'products';
    protected $fillable = [
        'title',
        'slug',
        'regular_price',
        'sale_price',
        'sku',
        
        'stock_status',
        'category_id',
        'short_description',
        'description',
        'attributes_title',
        'attributes_description',
        'total_sold',
        'image',
        'gallery',
        'status',
        'is_downloadable',
        'downloadable_file',
        'meta_tags',
        'meta_description',
        'badge',
        'tax_percentage',
    ];
    public function category(){
        return $this->hasOne('App\ProductCategory','id','category_id');
    }
    public function ratings(){
        return $this->hasMany('App\ProductRatings','product_id','id');
    }
}
