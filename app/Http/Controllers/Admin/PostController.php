<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::withTrashed()
            ->with(['author', 'category'])
            ->withCount('comments')
            ->latest()
            ->paginate(20);

        $stats = [
            'total'     => Post::count(),
            'published' => Post::published()->count(),
            'drafts'    => Post::draft()->count(),
        ];

        return view('admin.posts.index', compact('posts', 'stats'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.posts.edit', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        $data = $this->handleImageUpload($request, $data);
        $data['user_id']      = auth()->id();
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = Post::create($data);
        $post->syncTagsWithType($request->tags ?? [], 'post');

        return redirect()->route('admin.posts.index')
                         ->with('success', 'Post created!');
    }

    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validatePost($request, $post->id);
        $data = $this->handleImageUpload($request, $data);

        if ($data['status'] === 'published' && ! $post->published_at) {
            $data['published_at'] = now();
        }

        $post->update($data);
        $post->syncTagsWithType($request->tags ?? [], 'post');

        return back()->with('success', 'Post updated!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post moved to trash.');
    }

    public function restore(int $id)
    {
        Post::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Post restored.');
    }

    private function validatePost(Request $request, int $ignoreId = 0): array
    {
        return $request->validate([
            'title'            => 'required|string|max:200',
            'category_id'      => 'nullable|exists:categories,id',
            'excerpt'          => 'nullable|string|max:500',
            'body'             => 'required|string',
            'featured_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'status'           => 'required|in:draft,published',
            'meta_title'       => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'tags'             => 'nullable|array',
            'tags.*'           => 'string|max:50',
        ]);
    }

    private function handleImageUpload(Request $request, array $data): array
    {
        if (! $request->hasFile('featured_image')) {
            return $data;
        }

        $file  = $request->file('featured_image');
        $name  = uniqid('post_') . '.' . $file->extension();

        $img  = Image::read($file)->scaleDown(width: 1200);
        $path = 'posts/' . $name;
        Storage::disk('public')->put($path, $img->toJpeg(85));

        $thumb     = Image::read($file)->cover(400, 250);
        $thumbPath = 'posts/thumbs/' . $name;
        Storage::disk('public')->put($thumbPath, $thumb->toJpeg(80));

        $data['featured_image']       = $path;
        $data['featured_image_thumb'] = $thumbPath;

        return $data;
    }
}