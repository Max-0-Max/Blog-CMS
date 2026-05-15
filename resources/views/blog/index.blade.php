@extends('layouts.app')
@section('title', 'Blog')

@section('content')

{{-- ── PAGE HEADER ── --}}
<div style="margin-bottom:3rem; padding-bottom:2.5rem; border-bottom:1px solid #e8e3dc;">
    <p style="font-size:0.7rem;letter-spacing:0.14em;text-transform:uppercase;color:#c0392b;font-weight:600;margin-bottom:0.65rem;">
        The Journal
    </p>
    <h1 class="serif" style="font-size:clamp(2.6rem,6vw,4rem);font-weight:400;line-height:1.08;letter-spacing:-0.02em;color:#1a1a1a;margin-bottom:0.9rem;">
        Stories &amp; <em>Ideas</em><br>Worth Your Time
    </h1>
    <p style="font-size:0.95rem;color:#777;max-width:440px;line-height:1.7;">
        Essays, tutorials, and perspectives on craft, code, and the ideas that move things forward.
    </p>
</div>

{{-- ── SEARCH + FILTERS ── --}}
<div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.85rem;margin-bottom:2.75rem;">

    <form method="GET" style="display:flex;gap:0.5rem;flex:1;min-width:220px;">
        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
        <input name="search" value="{{ request('search') }}" placeholder="Search articles…"
               style="flex:1;border:1px solid #e8e3dc;background:#fff;border-radius:20px;
                      padding:0.5rem 1rem 0.5rem 1rem;font-size:0.85rem;font-family:'Inter',sans-serif;
                      color:#1a1a1a;outline:none;transition:border-color 0.15s;"
               onfocus="this.style.borderColor='#1a1a1a'" onblur="this.style.borderColor='#e8e3dc'">
        <button style="background:#1a1a1a;color:#f9f7f4;border:none;padding:0.5rem 1.25rem;
                       border-radius:20px;font-size:0.8rem;font-family:'Inter',sans-serif;font-weight:500;
                       cursor:pointer;transition:background 0.15s;"
                onmouseover="this.style.background='#c0392b'" onmouseout="this.style.background='#1a1a1a'">
            Search
        </button>
    </form>

    <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
        <a href="{{ route('blog.index') }}"
           style="padding:0.38rem 1rem;border-radius:20px;font-size:0.75rem;font-weight:500;
                  text-decoration:none;transition:all 0.15s;
                  {{ !request('category') ? 'background:#1a1a1a;color:#f9f7f4;border:1px solid #1a1a1a;' : 'background:#fff;color:#777;border:1px solid #e8e3dc;' }}">
            All
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('blog.index', ['category' => $cat->slug]) }}"
           style="padding:0.38rem 1rem;border-radius:20px;font-size:0.75rem;font-weight:500;
                  text-decoration:none;transition:all 0.15s;
                  {{ request('category') === $cat->slug ? 'background:#1a1a1a;color:#f9f7f4;border:1px solid #1a1a1a;' : 'background:#fff;color:#777;border:1px solid #e8e3dc;' }}">
            {{ $cat->name }} <span style="opacity:0.5;font-size:0.68rem;">({{ $cat->published_posts_count }})</span>
        </a>
        @endforeach
    </div>
</div>

{{-- ── POSTS ── --}}
@forelse($posts as $index => $post)

    @if($index === 0)
    {{-- FEATURED (first post, big) --}}
    <article style="display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center;
                    margin-bottom:3.5rem;padding-bottom:3.5rem;border-bottom:1px solid #e8e3dc;">
        <a href="{{ route('blog.show', $post) }}"
           style="display:block;overflow:hidden;border-radius:10px;aspect-ratio:4/3;background:#ede8e0;">
            @if($post->featured_image_thumb)
                <img src="{{ Storage::url($post->featured_image_thumb) }}" alt="{{ $post->title }}"
                     style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;"
                     onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
            @else
                <div style="width:100%;height:100%;background:linear-gradient(135deg,#ede8e0,#d9d3c8);
                            display:flex;align-items:center;justify-content:center;">
                    <span class="serif" style="font-size:3.5rem;opacity:0.18;color:#1a1a1a;">✦</span>
                </div>
            @endif
        </a>
        <div>
            <div style="display:flex;align-items:center;gap:0.65rem;margin-bottom:1rem;">
                @if($post->category)
                    <span style="font-size:0.7rem;font-weight:600;letter-spacing:0.1em;
                                 text-transform:uppercase;color:#c0392b;">{{ $post->category->name }}</span>
                    <span style="color:#ddd;">—</span>
                @endif
                <span style="font-size:0.75rem;color:#999;">{{ $post->published_at->format('M j, Y') }}</span>
            </div>
            <h2 class="serif" style="font-size:clamp(1.5rem,2.5vw,2rem);font-weight:400;line-height:1.2;
                                      letter-spacing:-0.01em;margin-bottom:0.85rem;">
                <a href="{{ route('blog.show', $post) }}"
                   style="color:#1a1a1a;text-decoration:none;transition:color 0.15s;"
                   onmouseover="this.style.color='#c0392b'" onmouseout="this.style.color='#1a1a1a'">
                    {{ $post->title }}
                </a>
            </h2>
            <p style="font-size:0.9rem;color:#777;line-height:1.75;margin-bottom:1.5rem;">
                {{ $post->excerpt }}
            </p>
            <div style="display:flex;align-items:center;gap:1rem;font-size:0.78rem;color:#999;">
                <div style="display:flex;align-items:center;gap:0.45rem;">
                    <div style="width:26px;height:26px;border-radius:50%;background:#ede8e0;
                                display:flex;align-items:center;justify-content:center;
                                font-size:0.68rem;font-weight:600;color:#888;">
                        {{ strtoupper(substr($post->author->name, 0, 1)) }}
                    </div>
                    <span style="color:#555;font-weight:500;">{{ $post->author->name }}</span>
                </div>
                <span>·</span>
                <span>{{ $post->readTime() }} min read</span>
                <span>·</span>
                <a href="{{ route('blog.show', $post) }}"
                   style="color:#1a1a1a;text-decoration:none;font-weight:500;border-bottom:1px solid #1a1a1a;padding-bottom:1px;transition:color 0.15s;display:flex;align-items:center;gap:4px;"
                   onmouseover="this.style.color='#c0392b';this.style.borderColor='#c0392b'"
                   onmouseout="this.style.color='#1a1a1a';this.style.borderColor='#1a1a1a'">
                    Read
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </article>

    @elseif($index === 1)
    {{-- GRID starts on 2nd post --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;margin-bottom:3rem;">
    @endif

    @if($index > 0)
    {{-- GRID CARD --}}
    <article style="display:flex;flex-direction:column;">
        <a href="{{ route('blog.show', $post) }}"
           style="display:block;overflow:hidden;border-radius:8px;aspect-ratio:16/10;
                  background:#ede8e0;margin-bottom:1.1rem;">
            @if($post->featured_image_thumb)
                <img src="{{ Storage::url($post->featured_image_thumb) }}" alt="{{ $post->title }}"
                     style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s ease;"
                     onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            @else
                <div style="width:100%;height:100%;background:linear-gradient(135deg,#ede8e0,#d9d3c8);
                            display:flex;align-items:center;justify-content:center;">
                    <span class="serif" style="font-size:2rem;opacity:0.2;color:#1a1a1a;">✦</span>
                </div>
            @endif
        </a>
        @if($post->category)
            <span style="font-size:0.68rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;
                         color:#c0392b;margin-bottom:0.5rem;">{{ $post->category->name }}</span>
        @endif
        <h2 class="serif" style="font-size:1.15rem;font-weight:400;line-height:1.3;margin-bottom:0.6rem;flex:1;">
            <a href="{{ route('blog.show', $post) }}"
               style="color:#1a1a1a;text-decoration:none;transition:color 0.15s;"
               onmouseover="this.style.color='#c0392b'" onmouseout="this.style.color='#1a1a1a'">
                {{ $post->title }}
            </a>
        </h2>
        <p style="font-size:0.83rem;color:#888;line-height:1.65;margin-bottom:0.85rem;
                  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
            {{ $post->excerpt }}
        </p>
        <div style="display:flex;align-items:center;justify-content:space-between;font-size:0.75rem;color:#aaa;">
            <span style="font-weight:500;color:#666;">{{ $post->author->name }}</span>
            <span>{{ $post->published_at->format('M j, Y') }}</span>
        </div>
    </article>
    @endif

    @if($loop->last && $index > 0)
    </div>{{-- close grid --}}
    @endif

@empty
<div style="text-align:center;padding:6rem 0;color:#aaa;">
    <p class="serif" style="font-size:1.6rem;margin-bottom:0.5rem;color:#999;">No posts found.</p>
    <p style="font-size:0.9rem;">Try a different search or category.</p>
</div>
@endforelse

{{-- ── PAGINATION ── --}}
<div style="margin-top:2rem;padding-top:2rem;border-top:1px solid #e8e3dc;">
    {{ $posts->links() }}
</div>

@endsection
