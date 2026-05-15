<?php
namespace App\Models;
use App\Models\User;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Comment extends Model
{
    protected $fillable = [
        'post_id', 'user_id', 'parent_id',
        'author_name', 'author_email', 'body', 'approved',
    ];
 
    protected $casts = ['approved' => 'boolean'];
 
    public function post(): BelongsTo  { return $this->belongsTo(Post::class); }

    public function user(): BelongsTo  { return $this->belongsTo(User::class); }

    public function parent(): BelongsTo { return $this->belongsTo(Comment::class, 'parent_id'); }

    public function replies(): HasMany  { return $this->hasMany(Comment::class, 'parent_id'); }
    
}