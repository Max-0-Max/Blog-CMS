<div style="display:grid;grid-template-columns:1fr 300px;gap:1.75rem;align-items:start;">

    {{-- ── LEFT: EDITOR ── --}}
    <div style="display:flex;flex-direction:column;gap:1.25rem;">

        @if($saved)
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:0.75rem 1.1rem;border-radius:8px;font-size:0.85rem;display:flex;align-items:center;justify-content:space-between;">
            <span>✓ Post saved successfully!</span>
            @if($post)
                <a href="{{ route('blog.show', $post) }}" target="_blank"
                   style="font-size:0.8rem;color:#15803d;font-weight:500;text-decoration:underline;">View post →</a>
            @endif
        </div>
        @endif

        {{-- Title --}}
        <div>
            <label class="form-label">Title <span style="color:#dc2626;">*</span></label>
            <input wire:model.live="title" type="text" placeholder="Post title…"
                   class="form-input form-input-lg" style="font-family:'Instrument Serif',serif;font-size:1.3rem;">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror
            @if($title)
                <p class="form-hint">Slug: /{{ Str::slug($title) }}</p>
            @endif
        </div>

        {{-- Excerpt --}}
        <div>
            <label class="form-label">Excerpt <span style="color:#a1a1aa;font-weight:400;">(shown on cards)</span></label>
            <textarea wire:model="excerpt" rows="2" placeholder="Short summary…" class="form-textarea" style="resize:none;"></textarea>
        </div>

        {{-- Body --}}
        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.4rem;">
                <label class="form-label" style="margin:0;">Body <span style="color:#dc2626;">*</span></label>
                <button wire:click="$toggle('showPreview')" type="button"
                        style="font-size:0.78rem;color:#2563eb;background:none;border:none;cursor:pointer;font-family:'Inter',sans-serif;font-weight:500;">
                    {{ $showPreview ? '← Edit' : 'Preview →' }}
                </button>
            </div>
            @if($showPreview)
                <div class="prose" style="background:#fff;border:1px solid #e4e4e7;border-radius:8px;padding:1.5rem;min-height:320px;font-size:0.95rem;">
                    {!! $body !!}
                </div>
            @else
                <textarea wire:model="body" rows="18" placeholder="Write in HTML…"
                          class="form-textarea" style="font-family:'Courier New',monospace;font-size:0.82rem;resize:vertical;"></textarea>
            @endif
            @error('body')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        {{-- Featured Image --}}
        <div>
            <label class="form-label">Featured Image</label>
            @if($featuredImagePreview ?? $post?->featured_image)
                <div style="margin-bottom:0.75rem;border-radius:8px;overflow:hidden;max-height:200px;">
                    <img src="{{ $featuredImagePreview ? $featuredImagePreview->temporaryUrl() : Storage::url($post->featured_image) }}"
                         style="width:100%;height:200px;object-fit:cover;">
                </div>
            @endif
            <input wire:model="featuredImage" type="file" accept="image/*"
                   class="form-input" style="padding:0.45rem 0.9rem;cursor:pointer;">
            <div wire:loading wire:target="featuredImage" style="font-size:0.78rem;color:#2563eb;margin-top:0.3rem;">Uploading…</div>
            @error('featuredImage')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        {{-- SEO --}}
        <details style="border:1px solid #e4e4e7;border-radius:10px;overflow:hidden;">
            <summary style="padding:0.85rem 1.1rem;background:#fafafa;font-size:0.82rem;font-weight:500;
                            color:#52525b;cursor:pointer;list-style:none;display:flex;align-items:center;gap:0.5rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                SEO Settings
            </summary>
            <div style="padding:1.1rem;display:flex;flex-direction:column;gap:0.85rem;">
                <div>
                    <label class="form-label">
                        Meta title
                        <span style="color:#a1a1aa;font-weight:400;">{{ strlen($metaTitle) }}/70</span>
                    </label>
                    <input wire:model="metaTitle" type="text" class="form-input">
                </div>
                <div>
                    <label class="form-label">
                        Meta description
                        <span style="color:#a1a1aa;font-weight:400;">{{ strlen($metaDescription) }}/160</span>
                    </label>
                    <textarea wire:model="metaDescription" rows="2" class="form-textarea" style="resize:none;"></textarea>
                </div>
            </div>
        </details>
    </div>

    {{-- ── RIGHT: SIDEBAR ── --}}
    <div style="display:flex;flex-direction:column;gap:1rem;position:sticky;top:72px;">

        {{-- Publish --}}
        <div class="card card-p">
            <p style="font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#a1a1aa;margin-bottom:1rem;">Publish</p>
            <div style="margin-bottom:1rem;">
                <label class="form-label">Status</label>
                <select wire:model="status" class="form-select">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
            <button wire:click="save" wire:loading.attr="disabled"
                    class="btn btn-primary" style="width:100%;justify-content:center;padding:0.65rem;">
                <span wire:loading.remove>Save Post</span>
                <span wire:loading>Saving…</span>
            </button>
        </div>

        {{-- Category --}}
        <div class="card card-p">
            <p style="font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#a1a1aa;margin-bottom:0.85rem;">Category</p>
            <select wire:model="categoryId" class="form-select">
                <option value="">— None —</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tags --}}
        <div class="card card-p">
            <p style="font-size:0.78rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#a1a1aa;margin-bottom:0.85rem;">Tags</p>
            @if(count($selectedTags))
            <div style="display:flex;flex-wrap:wrap;gap:0.4rem;margin-bottom:0.75rem;">
                @foreach($selectedTags as $tag)
                <span style="display:inline-flex;align-items:center;gap:4px;background:#f4f4f5;color:#3a3a3a;
                             font-size:0.75rem;font-weight:500;padding:3px 10px;border-radius:20px;">
                    {{ $tag }}
                    <button wire:click="removeTag('{{ $tag }}')"
                            style="background:none;border:none;cursor:pointer;color:#a1a1aa;padding:0;line-height:1;font-size:0.9rem;"
                            onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#a1a1aa'">×</button>
                </span>
                @endforeach
            </div>
            @endif
            <div style="display:flex;gap:0.5rem;">
                <input wire:model="tagInput" wire:keydown.enter.prevent="addTag"
                       type="text" placeholder="Add tag…" class="form-input" style="font-size:0.82rem;">
                <button wire:click="addTag" type="button" class="btn btn-ghost" style="padding:0.5rem 0.8rem;flex-shrink:0;">Add</button>
            </div>
        </div>

    </div>
</div>
