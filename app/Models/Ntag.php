<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ntag extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'slug',
    ];

    public function news()
    {
        return $this->belongsToMany(News::class,'news_tag', 'ntag_id', 'news_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
