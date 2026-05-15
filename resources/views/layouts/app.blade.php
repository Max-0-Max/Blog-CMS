<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('meta_description', '')">
    @if(Route::is('rss'))<link rel="alternate" type="application/rss+xml" href="{{ route('rss') }}">@endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        body { font-family: 'Inter', sans-serif; background: #f9f7f4; color: #1a1a1a; }
        .serif { font-family: 'Instrument Serif', Georgia, serif; }

        /* ── NAV ── */
        .site-nav {
            position: sticky; top: 0; z-index: 50;
            background: rgba(249,247,244,0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e8e3dc;
        }
        .nav-inner {
            max-width: 1100px; margin: 0 auto;
            padding: 0 2rem; height: 62px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .nav-logo {
            font-family: 'Instrument Serif', serif;
            font-size: 1.3rem; color: #1a1a1a; text-decoration: none;
            display: flex; align-items: center; gap: 6px;
        }
        .nav-logo span { color: #c0392b; }
        .nav-links { display: flex; align-items: center; gap: 1.75rem; list-style: none; margin: 0; padding: 0; }
        .nav-links a {
            font-size: 0.78rem; font-weight: 500; letter-spacing: 0.05em;
            text-transform: uppercase; color: #777; text-decoration: none;
            transition: color 0.15s;
        }
        .nav-links a:hover { color: #1a1a1a; }
        .nav-cta {
            background: #1a1a1a !important; color: #f9f7f4 !important;
            padding: 0.4rem 1.1rem; border-radius: 20px;
            font-size: 0.75rem !important; letter-spacing: 0.04em;
            transition: background 0.15s !important;
        }
        .nav-cta:hover { background: #c0392b !important; }

        /* ── MAIN ── */
        .page-wrap { max-width: 1100px; margin: 0 auto; padding: 3.5rem 2rem 5rem; }

        /* ── FOOTER ── */
        .site-footer {
            border-top: 1px solid #e8e3dc; padding: 2.5rem 2rem;
            text-align: center; background: #f4f1ec;
        }
        .site-footer p { font-size: 0.8rem; color: #999; }

        /* ── ALERTS ── */
        .flash { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;
                 padding: 0.75rem 1.1rem; border-radius: 10px; font-size: 0.85rem; margin-bottom: 1.5rem; }
        .flash-err { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

        /* ── PROSE ── */
        .prose h1,.prose h2,.prose h3 { font-family: 'Instrument Serif',serif; font-weight: 400; color: #1a1a1a; }
        .prose p { line-height: 1.85; color: #3a3a3a; margin-bottom: 1.25rem; }
        .prose a { color: #c0392b; }
        .prose img { border-radius: 8px; }
        .prose blockquote {
            border-left: 3px solid #c0392b; margin: 2rem 0; padding: 0.5rem 1.5rem;
            font-family: 'Instrument Serif',serif; font-style: italic; font-size: 1.2rem; color: #555;
        }
        .prose code { background: #f1f1f1; padding: 2px 6px; border-radius: 4px; font-size: 0.85em; }
        .prose pre { background: #1e1e2e; color: #cdd6f4; padding: 1.25rem 1.5rem; border-radius: 10px; overflow-x: auto; }
        .prose pre code { background: none; padding: 0; }
    </style>
</head>
<body>

<header class="site-nav">
    <div class="nav-inner">
        <a href="{{ route('blog.index') }}" class="nav-logo">
            {{ config('app.name') }}<span>.</span>
        </a>
        <nav>
            <ul class="nav-links">
                <li><a href="{{ route('blog.index') }}">Blog</a></li>
                <li><a href="{{ route('rss') }}" title="RSS Feed" style="display:flex;align-items:center;gap:4px;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M6.18 15.64a2.18 2.18 0 1 1 0 4.36 2.18 2.18 0 0 1 0-4.36M4 4.44A15.56 15.56 0 0 1 19.56 20h-2.83A12.73 12.73 0 0 0 4 7.27V4.44m0 5.66a9.9 9.9 0 0 1 9.9 9.9h-2.83A7.07 7.07 0 0 0 4 12.93V10.1z"/></svg>
                    RSS
                </a></li>
                @auth
                    <li><a href="{{ route('admin.posts.index') }}" class="nav-cta">Admin</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="nav-cta">Sign In</a></li>
                @endauth
            </ul>
        </nav>
    </div>
</header>

<main class="page-wrap">
    @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
    @yield('content')
</main>

<footer class="site-footer">
    <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
</footer>

@livewireScripts
</body>
</html>
