<?php
namespace App\Http\Controllers;
 
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
 
class PostController extends Controller
{
    // Blog index — paginated, filterable by category & tag
    public function index(Request $request)
    {
        $query = Post::published()
            ->with(['author', 'category', 'tags'])
            ->latest('published_at');
 
        if ($request->category) {
            $query->whereHas('category', fn($q) =>
                $q->where('slug', $request->category)
            );
        }
 
        if ($request->tag) {
            $query->withAnyTags([$request->tag]);
        }
 
        if ($request->search) {
            $query->where(fn($q) =>
                $q->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('excerpt', 'like', '%'.$request->search.'%')
            );
        }
 
        $posts      = $query->paginate(9)->withQueryString();
        $categories = Category::withCount('publishedPosts')->get();
 
        return view('blog.index', compact('posts', 'categories'));
    }
 
    // Single post
    public function show(Post $post)
    {
        abort_unless($post->isPublished(), 404);
 
        $post->load(['author', 'category', 'tags',
                     'approvedComments.user', 'approvedComments.replies.user']);
 
        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->latest('published_at')
            ->take(3)
            ->get();
 
        return view('blog.show', compact('post', 'related'));
    }
}