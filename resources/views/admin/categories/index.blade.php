@extends('layouts.admin')
@section('title', 'Categories')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;">
    <div>
        <h2 style="font-size:1rem;font-weight:600;color:#1a1a1a;margin:0 0 3px;">Categories</h2>
        <p style="font-size:0.8rem;color:#a1a1aa;margin:0;">Organise your posts into categories.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        New Category
    </a>
</div>

<div class="card" style="overflow:hidden;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Color</th>
                <th style="text-align:center;">Posts</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td style="font-weight:500;color:#1a1a1a;">{{ $category->name }}</td>
                <td style="font-family:'Courier New',monospace;font-size:0.78rem;color:#a1a1aa;">{{ $category->slug }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:0.6rem;">
                        <span style="display:inline-block;width:18px;height:18px;border-radius:50%;
                                     background:{{ $category->color }};border:1px solid rgba(0,0,0,0.1);"></span>
                        <span style="font-size:0.75rem;color:#a1a1aa;font-family:'Courier New',monospace;">{{ $category->color }}</span>
                    </div>
                </td>
                <td style="text-align:center;color:#71717a;">{{ $category->posts_count }}</td>
                <td style="text-align:right;">
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:0.75rem;">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           style="font-size:0.8rem;color:#2563eb;text-decoration:none;font-weight:500;transition:color 0.15s;"
                           onmouseover="this.style.color='#1d4ed8'" onmouseout="this.style.color='#2563eb'">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button style="background:none;border:none;font-size:0.8rem;color:#dc2626;cursor:pointer;font-family:'Inter',sans-serif;font-weight:500;padding:0;transition:opacity 0.15s;"
                                    onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:3rem;color:#a1a1aa;font-size:0.9rem;">
                    No categories yet.
                    <a href="{{ route('admin.categories.create') }}" style="color:#2563eb;text-decoration:none;font-weight:500;">Create one →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
