<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ config('app.name') }}</title>
        <link>{{ url('/') }}</link>
        <description>Latest blog posts</description>
        <language>en-us</language>
        <atom:link href="{{ route('rss') }}" rel="self" type="application/rss+xml"/>
        @foreach($posts as $post)
        <item>
            <title><![CDATA[{{ $post->title }}]]></title>
            <link>{{ route('blog.show', $post) }}</link>
            <guid>{{ route('blog.show', $post) }}</guid>
            <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
            <description><![CDATA[{{ $post->excerpt }}]]></description>
            @if($post->category)
            <category>{{ $post->category->name }}</category>
            @endif
        </item>
        @endforeach
    </channel>
</rss>
 