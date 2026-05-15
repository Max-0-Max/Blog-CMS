<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
 
class Category extends Model
{
    use HasSlug;
 
    protected $fillable = ['name', 'slug', 'description', 'color'];
 
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
 
    public function getRouteKeyName(): string { return 'slug'; }
 
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
 
    public function publishedPosts()
    {
        return $this->hasMany(Post::class)->published();
    }
}  