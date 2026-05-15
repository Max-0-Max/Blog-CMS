<?php
namespace App\Livewire;
 
use App\Models\Comment;
use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\Rule;
 
class CommentSection extends Component
{
    public Post $post;
 
    #[Rule('required|min:2|max:80')]
    public string $authorName = '';
 
    #[Rule('nullable|email')]
    public string $authorEmail = '';
 
    #[Rule('required|min:10|max:2000')]
    public string $body = '';
 
    public ?int $replyTo = null;
    public bool $submitted = false;
 
    public function mount(Post $post): void
    {
        $this->post = $post;
        // Pre-fill name/email if logged in
        if (auth()->check()) {
            $this->authorName  = auth()->user()->name;
            $this->authorEmail = auth()->user()->email;
        }
    }
 
    public function submit(): void
    {
        $this->validate();
 
        Comment::create([
            'post_id'      => $this->post->id,
            'user_id'      => auth()->id(),
            'parent_id'    => $this->replyTo,
            'author_name'  => $this->authorName,
            'author_email' => $this->authorEmail ?: null,
            'body'         => $this->body,
            'approved'     => auth()->check(), // auto-approve logged-in users
        ]);
 
        $this->reset('body', 'replyTo');
        $this->submitted = true;
    }
 
    public function setReply(int $commentId): void
    {
        $this->replyTo   = $commentId;
        $this->submitted = false;
    }
 
    public function render()
    {
        return view('livewire.comment-section', [
            'comments' => $this->post->approvedComments()->with('user','replies.user')->get(),
        ]);
    }
}
 