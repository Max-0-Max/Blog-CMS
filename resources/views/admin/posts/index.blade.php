@extends('layouts.admin')
@section('title', 'Posts')

@section('content')

{{-- ── STAT CARDS ── --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:2rem;">
    @foreach([
        ['Total Posts',   $stats['total'],     '#18181b', '📄'],
        ['Published',     $stats['published'], '#15803d', '✓'],
        ['Drafts',        $stats['drafts'],    '#92400e', '○'],
    ] as [$label, $val, $color, $icon])
    <div style="background:#fff;border:1px solid #e4e4e7;border-radius:12px;padding:1.25rem 1.5rem;">
        <p style="font-size:0.73rem;font-weight:500;letter-spacing:0.05em;text-transform:uppercase;color:#a1a1aa;margin-bottom:0.6rem;">
            {{ $label }}
        </p>
        <p style="font-size:2rem;font-weight:600;color:{{ $color }};line-height:1;">{{ $val }}</p>
    </div>
    @endforeach
</div>

{{-- ── TABLE ── --}}
<div class="card" style="overflow:hidden;">
    <div style="padding:1.1rem 1.5rem;border-bottom:1px solid #f4f4f5;display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:0.85rem;font-weight:600;color:#3a3a3a;">All Posts</span>
        <span style="font-size:0.78rem;color:#a1a1aa;">{{ $posts->total() }} total</span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th style="text-align:center;">Status</th>
                <th style="text-align:center;">Comments</th>
                <th style="text-align:center;">Published</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr style="{{ $post->trashed() ? 'opacity:0.45;' : '' }}">
                <td style="max-width:280px;">
                    <p style="font-weight:500;color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:260px;margin:0 0 2px;">
                        {{ $post->title }}
                    </p>
                    <p style="font-size:0.72rem;color:#a1a1aa;font-family:'Courier New',monospace;margin:0;">/{{ $post->slug }}</p>
                </td>
                <td style="color:#71717a;">{{ $post->category?->name ?? '—' }}</td>
                <td style="text-align:center;">
                    @if($post->trashed())
                        <span class="badge badge-gray">Trashed</span>
                    @elseif($post->status === 'published')
                        <span class="badge badge-green">Published</span>
                    @else
                        <span class="badge badge-amber">Draft</span>
                    @endif
                </td>
                <td style="text-align:center;color:#71717a;">{{ $post->comments_count }}</td>
                <td style="text-align:center;color:#a1a1aa;font-size:0.8rem;">
                    {{ $post->published_at?->format('M j, Y') ?? '—' }}
                </td>
                <td style="text-align:right;">
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.65rem;">
                        @if($post->trashed())
                            <form method="POST" action="{{ route('admin.posts.restore', $post->id) }}">
                                @csrf
                                <button style="background:none;border:none;font-size:0.8rem;color:#15803d;cursor:pointer;font-family:'Inter',sans-serif;font-weight:500;padding:0;transition:opacity 0.15s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">Restore</button>
                            </form>
                        @else
                            <a href="{{ route('blog.show', $post) }}" target="_blank"
                               style="font-size:0.8rem;color:#a1a1aa;text-decoration:none;font-weight:500;transition:color 0.15s;"
                               onmouseover="this.style.color='#1a1a1a'" onmouseout="this.style.color='#a1a1aa'">View</a>
                            <a href="{{ route('admin.posts.edit', $post) }}"
                               style="font-size:0.8rem;color:#2563eb;text-decoration:none;font-weight:500;transition:color 0.15s;"
                               onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">Edit</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Move to trash?')">
                                @csrf @method('DELETE')
                                <button style="background:none;border:none;font-size:0.8rem;color:#dc2626;cursor:pointer;font-family:'Inter',sans-serif;font-weight:500;padding:0;transition:opacity 0.15s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">Trash</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:3.5rem;color:#a1a1aa;font-size:0.9rem;">
                    No posts yet.
                    <a href="{{ route('admin.posts.create') }}" style="color:#2563eb;text-decoration:none;font-weight:500;">Create one →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:0.85rem 1.5rem;border-top:1px solid #f4f4f5;">
        {{ $posts->links() }}
    </div>
</div>

@endsection
