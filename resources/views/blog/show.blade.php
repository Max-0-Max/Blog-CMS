@extends('layouts.app')
@section('title', $post->meta_title ?? $post->title)
@section('meta_description', $post->meta_description ?? $post->excerpt)

@section('content')
<div style="max-width:720px;margin:0 auto;">

    {{-- ── BREADCRUMB ── --}}
    <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.78rem;color:#aaa;margin-bottom:2.25rem;">
        <a href="{{ route('blog.index') }}" style="color:#aaa;text-decoration:none;transition:color 0.15s;"
           onmouseover="this.style.color='#1a1a1a'" onmouseout="this.style.color='#aaa'">Journal</a>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        <span style="color:#555;">{{ $post->title }}</span>
    </div>

    {{-- ── META ── --}}
    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.75rem;margin-bottom:1.5rem;">
        @if($post->category)
            <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}"
               style="font-size:0.7rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;
                      color:#c0392b;text-decoration:none;padding:3px 10px;border:1px solid #f5c6c6;
                      border-radius:20px;background:#fdf2f2;transition:all 0.15s;"
               onmouseover="this.style.background='#c0392b';this.style.color='#fff';this.style.borderColor='#c0392b'"
               onmouseout="this.style.background='#fdf2f2';this.style.color='#c0392b';this.style.borderColor='#f5c6c6'">
                {{ $post->category->name }}
            </a>
        @endif
        <span style="font-size:0.8rem;color:#999;">{{ $post->published_at->format('F j, Y') }}</span>
        <span style="color:#ddd;">·</span>
        <span style="font-size:0.8rem;color:#999;">{{ $post->readTime() }} min read</span>
    </div>

    {{-- ── TITLE ── --}}
    <h1 class="serif" style="font-size:clamp(2rem,5vw,2.85rem);font-weight:400;line-height:1.12;
                               letter-spacing:-0.02em;color:#1a1a1a;margin-bottom:1.5rem;">
        {{ $post->title }}
    </h1>

    {{-- ── AUTHOR ROW ── --}}
    <div style="display:flex;align-items:center;gap:0.75rem;padding:1rem 0;
                border-top:1px solid #e8e3dc;border-bottom:1px solid #e8e3dc;margin-bottom:2.5rem;">
        <div style="width:36px;height:36px;border-radius:50%;background:#ede8e0;
                    display:flex;align-items:center;justify-content:center;
                    font-size:0.8rem;font-weight:600;color:#777;flex-shrink:0;">
            {{ strtoupper(substr($post->author->name, 0, 1)) }}
        </div>
        <div>
            <div style="font-size:0.85rem;font-weight:500;color:#1a1a1a;">{{ $post->author->name }}</div>
            <div style="font-size:0.75rem;color:#aaa;">Published {{ $post->published_at->diffForHumans() }}</div>
        </div>
    </div>

    {{-- ── FEATURED IMAGE ── --}}
    @if($post->featured_image)
        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}"
             style="width:100%;height:auto;max-height:460px;object-fit:cover;border-radius:10px;
                    margin-bottom:2.75rem;display:block;">
    @endif

    {{-- ── BODY ── --}}
    <div class="prose" style="font-size:1rem;line-height:1.85;color:#2d2d2d;">
        {!! $post->body !!}
    </div>

    {{-- ── TAGS ── --}}
    @if($post->tags->count())
        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:2.5rem;padding-top:2rem;
                    border-top:1px solid #e8e3dc;">
            <span style="font-size:0.75rem;color:#aaa;font-weight:500;align-self:center;margin-right:0.25rem;">Tags:</span>
            @foreach($post->tags as $tag)
                <a href="{{ route('blog.index', ['tag' => $tag->name]) }}"
                   style="background:#f4f1ec;color:#555;font-size:0.75rem;font-weight:500;
                          padding:4px 12px;border-radius:20px;text-decoration:none;transition:all 0.15s;"
                   onmouseover="this.style.background='#ede8e0';this.style.color='#1a1a1a'"
                   onmouseout="this.style.background='#f4f1ec';this.style.color='#555'">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>
    @endif

    <div style="border-top:1px solid #e8e3dc;margin-top:3rem;margin-bottom:3rem;"></div>

    {{-- ── RELATED POSTS ── --}}
    @if($related->count())
    <div style="margin-bottom:3.5rem;">
        <h3 class="serif" style="font-size:1.3rem;font-weight:400;color:#1a1a1a;margin-bottom:1.4rem;">
            Continue Reading
        </h3>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;">
            @foreach($related as $rel)
            <a href="{{ route('blog.show', $rel) }}"
               style="background:#fff;border:1px solid #e8e3dc;border-radius:10px;padding:1rem 1.1rem;
                      text-decoration:none;transition:border-color 0.15s,box-shadow 0.15s;display:block;"
               onmouseover="this.style.borderColor='#c0392b';this.style.boxShadow='0 4px 12px rgba(192,57,43,0.08)'"
               onmouseout="this.style.borderColor='#e8e3dc';this.style.boxShadow='none'">
                @if($rel->category)
                    <span style="font-size:0.65rem;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:#c0392b;">{{ $rel->category->name }}</span>
                @endif
                <p style="font-size:0.88rem;font-weight:500;color:#1a1a1a;margin:0.35rem 0 0.5rem;line-height:1.4;
                           display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    {{ $rel->title }}
                </p>
                <span style="font-size:0.73rem;color:#aaa;">{{ $rel->published_at->format('M j') }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── COMMENTS ── --}}
    <livewire:comment-section :post="$post" />

</div>
@endsection
