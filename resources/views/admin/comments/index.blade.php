@extends('layouts.admin')
@section('title', 'Comments')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;">
    <div>
        <h2 style="font-size:1rem;font-weight:600;color:#1a1a1a;margin:0 0 3px;">Comments</h2>
        <p style="font-size:0.8rem;color:#a1a1aa;margin:0;">{{ $comments->total() }} total comments</p>
    </div>
</div>

<div style="display:flex;flex-direction:column;gap:0.75rem;">
    @forelse($comments as $comment)
    <div style="background:#fff;border:1px solid #e4e4e7;border-radius:12px;padding:1.1rem 1.25rem;
                display:flex;align-items:flex-start;gap:1rem;transition:border-color 0.15s;"
         onmouseover="this.style.borderColor='#d4d4d8'" onmouseout="this.style.borderColor='#e4e4e7'">

        {{-- Avatar --}}
        <div style="width:34px;height:34px;border-radius:50%;background:#f4f4f5;flex-shrink:0;
                    display:flex;align-items:center;justify-content:center;font-size:0.78rem;font-weight:600;color:#71717a;">
            {{ strtoupper(substr($comment->user?->name ?? $comment->author_name ?? 'G', 0, 1)) }}
        </div>

        {{-- Content --}}
        <div style="flex:1;min-width:0;">
            <div style="display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap;margin-bottom:0.4rem;">
                <span style="font-size:0.85rem;font-weight:500;color:#1a1a1a;">
                    {{ $comment->user?->name ?? $comment->author_name ?? 'Guest' }}
                </span>
                <span style="color:#e4e4e7;">·</span>
                <span style="font-size:0.75rem;color:#a1a1aa;">{{ $comment->created_at->diffForHumans() }}</span>
                <span style="color:#e4e4e7;">·</span>
                <a href="{{ route('blog.show', $comment->post) }}" target="_blank"
                   style="font-size:0.75rem;color:#2563eb;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:240px;display:block;transition:color 0.15s;"
                   onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">
                    {{ $comment->post->title }}
                </a>
            </div>
            <p style="font-size:0.88rem;color:#3a3a3a;line-height:1.6;margin:0;">{{ $comment->body }}</p>
        </div>

        {{-- Delete --}}
        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST"
              onsubmit="return confirm('Delete this comment?')" style="flex-shrink:0;">
            @csrf @method('DELETE')
            <button class="btn btn-danger" style="font-size:0.75rem;padding:0.35rem 0.8rem;">Delete</button>
        </form>
    </div>
    @empty
    <div style="background:#fff;border:1px solid #e4e4e7;border-radius:12px;padding:4rem;text-align:center;color:#a1a1aa;">
        <p style="font-size:0.95rem;">No comments yet.</p>
    </div>
    @endforelse
</div>

@if($comments->hasPages())
    <div style="margin-top:1.5rem;">{{ $comments->links() }}</div>
@endif

@endsection
