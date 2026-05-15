<?php
namespace App\Http\Controllers;
 
use App\Models\Post;
 
class RssController extends Controller
{
    public function feed()
    {
        $posts = Post::published()
            ->with('author', 'category')
            ->latest('published_at')
            ->take(20)
            ->get();
 
        return response()->view('rss', compact('posts'))
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
 