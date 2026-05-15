<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f4f6; color: #1a1a1a; margin: 0; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 220px; flex-shrink: 0;
            background: #18181b; color: #e4e4e7;
            display: flex; flex-direction: column;
            min-height: 100vh; position: fixed; top: 0; left: 0; bottom: 0;
        }
        .sidebar-logo {
            padding: 1.4rem 1.5rem 1.2rem;
            font-family: 'Instrument Serif', serif;
            font-size: 1.15rem; color: #fff;
            border-bottom: 1px solid #27272a;
            display: flex; align-items: center; gap: 8px;
        }
        .sidebar-logo span { color: #f87171; }
        .sidebar-section {
            padding: 1rem 1rem 0.5rem;
            font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase; color: #52525b;
        }
        .sidebar nav { flex: 1; padding: 0.5rem 0.75rem; }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 0.55rem 0.85rem; border-radius: 8px;
            color: #a1a1aa; text-decoration: none;
            font-size: 0.85rem; font-weight: 500;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
        }
        .sidebar-link:hover { background: #27272a; color: #e4e4e7; }
        .sidebar-link.active { background: #3f3f46; color: #fff; }
        .sidebar-link svg { width: 16px; height: 16px; flex-shrink: 0; }
        .sidebar-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid #27272a;
        }
        .sidebar-user { font-size: 0.8rem; color: #71717a; margin-bottom: 0.6rem; font-weight: 500; }
        .sidebar-user span { color: #d4d4d8; }
        .logout-btn {
            background: none; border: 1px solid #3f3f46; color: #71717a;
            font-size: 0.75rem; padding: 0.35rem 0.85rem; border-radius: 6px;
            cursor: pointer; font-family: 'Inter',sans-serif; transition: all 0.15s;
        }
        .logout-btn:hover { background: #3f3f46; color: #e4e4e7; }

        /* ── MAIN ── */
        .admin-body { margin-left: 220px; min-height: 100vh; display: flex; flex-direction: column; }
        .admin-topbar {
            background: #fff; border-bottom: 1px solid #e4e4e7;
            padding: 0 2.5rem; height: 56px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 40;
        }
        .admin-topbar h1 { font-size: 0.95rem; font-weight: 600; color: #1a1a1a; margin: 0; }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }
        .admin-content { padding: 2.25rem 2.5rem; flex: 1; }

        /* ── FLASH ── */
        .flash { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;
                 padding: 0.75rem 1.1rem; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1.5rem; }

        /* ── CARDS ── */
        .card { background: #fff; border: 1px solid #e4e4e7; border-radius: 12px; }
        .card-p { padding: 1.4rem 1.6rem; }

        /* ── TABLE ── */
        .data-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        .data-table thead tr { background: #fafafa; border-bottom: 1px solid #e4e4e7; }
        .data-table th { text-align: left; padding: 0.75rem 1.1rem; font-size: 0.72rem;
                         font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: #71717a; }
        .data-table tbody tr { border-bottom: 1px solid #f4f4f5; transition: background 0.1s; }
        .data-table tbody tr:hover { background: #fafafa; }
        .data-table td { padding: 0.85rem 1.1rem; color: #3a3a3a; vertical-align: middle; }
        .data-table tbody tr:last-child { border-bottom: none; }

        /* ── BADGES ── */
        .badge { display: inline-flex; align-items: center; padding: 3px 10px;
                 border-radius: 20px; font-size: 0.72rem; font-weight: 500; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-amber { background: #fef9c3; color: #92400e; }
        .badge-gray  { background: #f4f4f5; color: #71717a; }
        .badge-red   { background: #fee2e2; color: #991b1b; }

        /* ── BUTTONS ── */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 0.5rem 1.1rem;
               border-radius: 8px; font-size: 0.82rem; font-weight: 500; cursor: pointer;
               border: none; text-decoration: none; font-family: 'Inter',sans-serif; transition: all 0.15s; }
        .btn-primary { background: #18181b; color: #fff; }
        .btn-primary:hover { background: #c0392b; }
        .btn-danger  { background: #fee2e2; color: #991b1b; }
        .btn-danger:hover { background: #fecaca; }
        .btn-ghost   { background: transparent; color: #71717a; border: 1px solid #e4e4e7; }
        .btn-ghost:hover { background: #fafafa; color: #1a1a1a; }

        /* ── FORM ── */
        .form-label { display: block; font-size: 0.8rem; font-weight: 500; color: #52525b; margin-bottom: 0.4rem; }
        .form-input, .form-select, .form-textarea {
            width: 100%; border: 1px solid #e4e4e7; border-radius: 8px;
            padding: 0.6rem 0.9rem; font-size: 0.875rem; font-family: 'Inter',sans-serif;
            background: #fff; color: #1a1a1a; outline: none; transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: #a1a1aa; box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }
        .form-input-lg { font-size: 1rem; padding: 0.75rem 1rem; }
        .form-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.3rem; }
        .form-hint  { font-size: 0.73rem; color: #a1a1aa; margin-top: 0.3rem; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        {{ config('app.name') }}<span>.</span>
    </div>
    <nav>
        <div class="sidebar-section">Content</div>
        <a href="{{ route('admin.posts.index') }}" class="sidebar-link {{ Route::is('admin.posts*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10,9 9,9 8,9"/></svg>
            Posts
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ Route::is('admin.categories*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            Categories
        </a>
        <a href="{{ route('admin.comments.index') }}" class="sidebar-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Comments
        </a>
        <div class="sidebar-section" style="margin-top:0.75rem;">View</div>
        <a href="{{ route('blog.index') }}" target="_blank" class="sidebar-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            View Site
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">Signed in as <span>{{ auth()->user()->name }}</span></div>
        <form method="POST" action="/logout">
            @csrf
            <button class="logout-btn">Sign out</button>
        </form>
    </div>
</div>

<div class="admin-body">
    <div class="admin-topbar">
        <h1>@yield('title', 'Dashboard')</h1>
        <div class="topbar-right">
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                New Post
            </a>
        </div>
    </div>
    <div class="admin-content">
        @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
        @yield('content')
    </div>
</div>

@livewireScripts
</body>
</html>
