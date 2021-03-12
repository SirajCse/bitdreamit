<?php

namespace App\Models;

use App\Models\Tag;
use App\Models\User;
use App\Models\BlogCategory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/*use Spatie\Feed\Feedable;
use Spatie\Feed\FeedItem;*/


class Blog extends Model /*implements Feedable*/
{
	use HasFactory;
    protected $table = 'blogs';
    protected $fillable = ['title','status','slug','excerpt','content','feature','blog_categories_id','image','user_id','publish_at','is_approved','meta_description','meta_tags'];

    public function category(){
        return $this->belongsTo('App\Models\BlogCategory','blog_categories_id');
    }
    public function user(){
        return $this->belongsTo('App\Models\User','user_id');
    }

    public function createTags($str)
    {
        $tags = explode(",", $str);
        $tagIds = [];

        foreach ($tags as $tag)
        {
            $newTag = Tag::firstOrCreate([
                'slug' => \Str::slug($tag),
                'name' => ucwords(trim($tag))
            ]);

            $tagIds[] = $newTag->id;
        }
        $this->tags()->sync($tagIds);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function image()
    {
        return url('/').$this->image;
    }
    public function thumb()
    {
        return url('/').pathinfo("$this->image",PATHINFO_DIRNAME).'/thumbs/'.pathinfo("$this->image",PATHINFO_FILENAME).'.'.pathinfo("$this->image",PATHINFO_EXTENSION);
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


    public static function archives()
    {

        return static::selectRaw('count(id) as post_count, year(created_at) year, month(created_at) month')
            ->where("created_at", "<=", Carbon::now())
            ->groupBy('year', 'month')
            ->orderByRaw('min(created_at) desc')
            ->get();
    }

    public function scopeFilter($query, $filter)
    {
        if (isset($filter['month']) && $month = $filter['month']) {
                $query->whereRaw('month(created_at) = ?', [$month]);
        }

        if (isset($filter['year']) && $year = $filter['year']) {
                $query->whereRaw('year(created_at) = ?', [$year]);
        }

        // check if any term entered
        if (isset($filter['term']) && $term = strtolower($filter['term']))
        {
            $query->where(function($q) use ($term) {
                $q->whereHas('user', function($qr) use ($term) {
                    $qr->where('username', 'LIKE', "%{$term}%");
                });
                $q->orWhereHas('tags', function($qr) use ($term) {
                    $qr->where('name', 'LIKE', "%{$term}%");
                });
                $q->orWhereHas('category', function($qr) use ($term) {
                    $qr->where('name', 'LIKE', "%{$term}%");
                });
                $q->orWhere('title', 'LIKE', "%{$term}%");
                $q->orWhere('excerpt', 'LIKE', "%{$term}%");
            });
        }
    }

   /* public function toFeedItem() : FeedItem
    {
        return FeedItem::create([
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->excerpt,
            'updated' => $this->updated_at,
            'link' => route('frontend.blog.single',$this->slug),
            'author' => $this->author,
        ]);
    }

    public static function getAllFeedItems()
    {
        return Blog::all();
    }*/
}
