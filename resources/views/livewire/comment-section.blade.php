<div>
    {{-- ── HEADING ── --}}
    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:2rem;">
        <h3 style="font-family:'Instrument Serif',serif;font-size:1.4rem;font-weight:400;color:#1a1a1a;margin:0;">
            Discussion
        </h3>
        <span style="background:#f4f1ec;color:#888;font-size:0.72rem;font-weight:600;
                     padding:3px 10px;border-radius:20px;">
            {{ $comments->count() }}
        </span>
    </div>

    {{-- ── COMMENTS LIST ── --}}
    @if($comments->count())
    <div style="display:flex;flex-direction:column;gap:1.75rem;margin-bottom:2.5rem;">
        @foreach($comments as $comment)
        <div style="display:flex;gap:0.9rem;">
            {{-- Avatar --}}
            <div style="width:34px;height:34px;border-radius:50%;background:#ede8e0;flex-shrink:0;
                        display:flex;align-items:center;justify-content:center;font-size:0.75rem;
                        font-weight:600;color:#888;margin-top:2px;">
                {{ strtoupper(substr($comment->author_name, 0, 1)) }}
            </div>
            <div style="flex:1;">
                <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.35rem;">
                    <span style="font-size:0.85rem;font-weight:600;color:#1a1a1a;">{{ $comment->author_name }}</span>
                    <span style="font-size:0.75rem;color:#bbb;">{{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <p style="font-size:0.9rem;color:#3a3a3a;line-height:1.7;margin:0 0 0.5rem;">{{ $comment->body }}</p>
                <button wire:click="setReply({{ $comment->id }})"
                        style="background:none;border:none;font-size:0.75rem;color:#c0392b;cursor:pointer;
                               font-family:'Inter',sans-serif;font-weight:500;padding:0;transition:opacity 0.15s;"
                        onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                    Reply
                </button>

                {{-- Replies --}}
                @foreach($comment->replies as $reply)
                <div style="display:flex;gap:0.75rem;margin-top:1.1rem;padding-left:1rem;
                            border-left:2px solid #e8e3dc;">
                    <div style="width:28px;height:28px;border-radius:50%;background:#f4f1ec;flex-shrink:0;
                                display:flex;align-items:center;justify-content:center;font-size:0.68rem;
                                font-weight:600;color:#999;">
                        {{ strtoupper(substr($reply->author_name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.3rem;">
                            <span style="font-size:0.8rem;font-weight:600;color:#1a1a1a;">{{ $reply->author_name }}</span>
                            <span style="font-size:0.72rem;color:#bbb;">{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        <p style="font-size:0.86rem;color:#3a3a3a;line-height:1.65;margin:0;">{{ $reply->body }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── COMMENT FORM ── --}}
    <div style="background:#fff;border:1px solid #e8e3dc;border-radius:12px;padding:1.5rem;">
        @if($submitted)
            <div style="text-align:center;padding:1.5rem 0;color:#15803d;">
                <p style="font-size:1rem;font-weight:500;margin-bottom:0.25rem;">Comment submitted!</p>
                <p style="font-size:0.85rem;color:#a1a1aa;">Your comment is awaiting review.</p>
            </div>
        @else
            <div style="margin-bottom:1.25rem;">
                @if($replyTo)
                    <div style="display:flex;align-items:center;justify-content:space-between;
                                background:#fdf8f6;border:1px solid #f5c6c6;border-radius:8px;padding:0.65rem 1rem;margin-bottom:1rem;">
                        <span style="font-size:0.82rem;color:#c0392b;font-weight:500;">Replying to a comment</span>
                        <button wire:click="$set('replyTo', null)"
                                style="background:none;border:none;font-size:0.8rem;color:#bbb;cursor:pointer;
                                       font-family:'Inter',sans-serif;transition:color 0.15s;"
                                onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#bbb'">
                            Cancel
                        </button>
                    </div>
                @else
                    <h4 style="font-family:'Instrument Serif',serif;font-size:1.1rem;font-weight:400;color:#1a1a1a;margin:0 0 1rem;">
                        Leave a comment
                    </h4>
                @endif
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-bottom:0.75rem;">
                <div>
                    <input wire:model="authorName" type="text" placeholder="Your name *"
                           style="width:100%;border:1px solid #e8e3dc;border-radius:8px;padding:0.6rem 0.9rem;
                                  font-size:0.875rem;font-family:'Inter',sans-serif;color:#1a1a1a;outline:none;
                                  transition:border-color 0.15s;"
                           onfocus="this.style.borderColor='#1a1a1a'" onblur="this.style.borderColor='#e8e3dc'">
                    @error('authorName')<p style="font-size:0.72rem;color:#dc2626;margin:3px 0 0;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <input wire:model="authorEmail" type="email" placeholder="Email (optional)"
                           style="width:100%;border:1px solid #e8e3dc;border-radius:8px;padding:0.6rem 0.9rem;
                                  font-size:0.875rem;font-family:'Inter',sans-serif;color:#1a1a1a;outline:none;
                                  transition:border-color 0.15s;"
                           onfocus="this.style.borderColor='#1a1a1a'" onblur="this.style.borderColor='#e8e3dc'">
                </div>
            </div>

            <textarea wire:model="body" rows="4" placeholder="Write your comment…"
                      style="width:100%;border:1px solid #e8e3dc;border-radius:8px;padding:0.6rem 0.9rem;
                             font-size:0.875rem;font-family:'Inter',sans-serif;color:#1a1a1a;outline:none;
                             resize:none;margin-bottom:0.5rem;transition:border-color 0.15s;"
                      onfocus="this.style.borderColor='#1a1a1a'" onblur="this.style.borderColor='#e8e3dc'"></textarea>
            @error('body')<p style="font-size:0.72rem;color:#dc2626;margin:0 0 0.75rem;">{{ $message }}</p>@enderror

            <button wire:click="submit"
                    style="background:#1a1a1a;color:#f9f7f4;border:none;padding:0.6rem 1.4rem;
                           border-radius:8px;font-size:0.82rem;font-family:'Inter',sans-serif;font-weight:500;
                           cursor:pointer;transition:background 0.15s;"
                    onmouseover="this.style.background='#c0392b'" onmouseout="this.style.background='#1a1a1a'">
                Post Comment
            </button>
        @endif
    </div>
</div>
