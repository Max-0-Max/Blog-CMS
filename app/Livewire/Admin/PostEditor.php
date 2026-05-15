<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class PostEditor extends Component
{
    use WithFileUploads;

    public ?Post $post = null;

    #[Rule('required|min:3|max:200')]
    public string $title = '';

    #[Rule('nullable|max:500')]
    public string $excerpt = '';

    #[Rule('required')]
    public string $body = '';

    #[Rule('nullable|exists:categories,id')]
    public ?int $categoryId = null;

    #[Rule('required|in:draft,published')]
    public string $status = 'draft';

    #[Rule('nullable|max:70')]
    public string $metaTitle = '';

    #[Rule('nullable|max:160')]
    public string $metaDescription = '';

    #[Rule('nullable|image|max:2048')]
    public $featuredImage = null;

    public ?string $existingImage = null;

    public array  $selectedTags = [];
    public string $tagInput     = '';
    public bool   $showPreview  = false;
    public bool   $saved        = false;

    // ── Mount ─────────────────────────────────────────────────
    public function mount(?Post $post = null): void
    {
        if ($post && $post->exists) {
            $this->post            = $post;
            $this->title           = $post->title;
            $this->excerpt         = $post->excerpt ?? '';
            $this->body            = $post->body;
            $this->categoryId      = $post->category_id;
            $this->status          = $post->status;
            $this->metaTitle       = $post->meta_title ?? '';
            $this->metaDescription = $post->meta_description ?? '';
            $this->selectedTags    = $post->tags->pluck('name')->toArray();
            $this->existingImage   = $post->featured_image;
        }
    }

    // ── Tag helpers ───────────────────────────────────────────
    public function addTag(): void
    {
        $tag = trim($this->tagInput);
        if ($tag && ! in_array($tag, $this->selectedTags)) {
            $this->selectedTags[] = $tag;
        }
        $this->tagInput = '';
    }

    public function removeTag(string $tag): void
    {
        $this->selectedTags = array_values(
            array_filter($this->selectedTags, fn($t) => $t !== $tag)
        );
    }

    // ── Save ──────────────────────────────────────────────────
    public function save(): void
    {
        $this->validate();

        $data = [
            'user_id'          => auth()->id(),
            'title'            => $this->title,
            'excerpt'          => $this->excerpt ?: null,
            'body'             => $this->body,
            'category_id'      => $this->categoryId,
            'status'           => $this->status,
            'meta_title'       => $this->metaTitle ?: null,
            'meta_description' => $this->metaDescription ?: null,
        ];

        if ($this->status === 'published' && (! $this->post || ! $this->post->published_at)) {
            $data['published_at'] = now();
        }

        // ── Image upload ──────────────────────────────────────
        if ($this->featuredImage) {
            // Delete old images if replacing
            if ($this->post?->featured_image) {
                Storage::disk('public')->delete($this->post->featured_image);
                Storage::disk('public')->delete($this->post->featured_image_thumb);
            }

            $path  = $this->featuredImage->store('posts', 'public');
            $thumb = 'posts/thumbs/' . basename($path);

            Storage::disk('public')->makeDirectory('posts/thumbs');

            Image::read(Storage::disk('public')->path($path))
                ->cover(600, 400)
                ->save(Storage::disk('public')->path($thumb));

            $data['featured_image']       = $path;
            $data['featured_image_thumb'] = $thumb;
            $this->existingImage          = $path;
        }

        // ── Persist ───────────────────────────────────────────
        if ($this->post && $this->post->exists) {
            $this->post->update($data);
        } else {
            $this->post = Post::create($data);
        }

        $this->post->syncTagsWithType($this->selectedTags, 'post');

        $this->featuredImage = null; // reset file input
        $this->saved         = true;
        $this->dispatch('post-saved');
    }

    // ── Auto-populate meta from title ─────────────────────────
    public function updatedTitle(): void
    {
        if (empty($this->metaTitle)) {
            $this->metaTitle = substr($this->title, 0, 70);
        }
    }

    public function render()
    {
        return view('livewire.admin.post-editor', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}