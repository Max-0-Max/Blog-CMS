<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Tags\HasTags;

class Post extends Model
{
    use HasSlug, HasTags, SoftDeletes;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'excerpt',
        'body', 'featured_image', 'featured_image_thumb',
        'status', 'meta_title', 'meta_description', 'published_at' 
    ];

    protected $casts = ['published_at' => 'datetime',
    ];

        // ── Slug config ───────────────────────────────────────────
         public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(80);
    }

    public function getRouteKeyName (): string { return 'slug'; }

        // ── Relationships ─────────────────────────────────────────
        public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
 
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
 
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
 
    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('approved', true)->whereNull('parent_id');
    }
    
    // ── Scopes ────────────────────────────────────────────────
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now());
    }
 
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
 
    // ── Helpers ───────────────────────────────────────────────
    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at?->isPast();
    }
 
    public function readTime(): int
    {
        return (int) ceil(str_word_count(strip_tags($this->body)) / 200);
    }
};