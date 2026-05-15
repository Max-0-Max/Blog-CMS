{{-- ════════════════════════════════════════════════════
     resources/views/admin/categories/create.blade.php
     ════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'New Category')

@section('content')
<div style="max-width:560px;">

    <div style="margin-bottom:1.75rem;">
        <a href="{{ route('admin.categories.index') }}"
           style="font-size:0.8rem;color:#a1a1aa;text-decoration:none;display:inline-flex;align-items:center;gap:4px;margin-bottom:0.75rem;transition:color 0.15s;"
           onmouseover="this.style.color='#1a1a1a'" onmouseout="this.style.color='#a1a1aa'">
            ← Back to categories
        </a>
        <h2 style="font-size:1rem;font-weight:600;color:#1a1a1a;margin:0;">New Category</h2>
    </div>

    <div class="card card-p">
        <form method="POST" action="{{ route('admin.categories.store') }}" style="display:flex;flex-direction:column;gap:1.1rem;">
            @csrf

            <div>
                <label class="form-label">Name <span style="color:#dc2626;">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="e.g. Technology" autofocus>
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Slug</label>
                <input type="text" name="slug" value="{{ old('slug') }}" class="form-input" placeholder="Auto-generated from name">
                <p class="form-hint">Leave blank to auto-generate.</p>
                @error('slug')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Color</label>
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <input type="color" name="color" value="{{ old('color', '#6366f1') }}"
                           style="width:44px;height:36px;border:1px solid #e4e4e7;border-radius:8px;cursor:pointer;padding:2px;">
                    <span style="font-size:0.8rem;color:#a1a1aa;">Used for category badge color</span>
                </div>
                @error('color')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div style="padding-top:0.5rem;border-top:1px solid #f4f4f5;display:flex;gap:0.75rem;">
                <button type="submit" class="btn btn-primary">Create Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
