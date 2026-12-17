<div class="ct-root">
    <style>
        .ct-root {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }
        .ct-heading {
            display: flex;
            align-items: baseline;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }
        .ct-heading .ct-count {
            font-weight: 400;
            color: #6b7280;
        }
        .ct-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .ct-comment {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }
        .ct-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 9999px;
            background: #f3f4f6;
            color: #4b5563;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
        .ct-box {
            flex: 1;
            min-width: 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            background: var(--color-white);
        }
        .ct-box-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }
        .ct-author {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }
        .ct-meta {
            font-size: 12px;
            color: #6b7280;
        }
        .ct-box-body {
            padding: 12px;
            font-size: 14px;
            line-height: 1.6;
            color: #1f2937;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .ct-empty {
            font-size: 14px;
            color: #6b7280;
        }
        .ct-review {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding-top: 4px;
        }
        .ct-review-label {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin-right: 4px;
        }
        .ct-compose {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }
        .ct-compose-box {
            border-color: #d1d5db;
        }
        .ct-textarea {
            display: block;
            width: 100%;
            min-height: 88px;
            padding: 12px;
            font-size: 14px;
            line-height: 1.6;
            color: #1f2937;
            background: transparent;
            border: 0;
            resize: vertical;
        }
        .ct-textarea:focus {
            outline: none;
        }
        .ct-compose-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding: 8px 12px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }
        .ct-error {
            font-size: 12px;
            color: #b91c1c;
            margin-right: auto;
        }
        .ct-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 14px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.25rem;
            color: #374151;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            white-space: nowrap;
        }
        .ct-btn:hover {
            background: #f9fafb;
        }
        .ct-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .ct-btn-primary {
            color: #fff;
            background: #111827;
            border-color: #111827;
        }
        .ct-btn-primary:hover {
            background: #1f2937;
        }
    </style>

    <div class="ct-heading">
        Comments
        <span class="ct-count">{{ $this->comments()->count() }}</span>
    </div>

    @if ($this->canRequestReview() || $this->canReview())
        <div class="ct-review">
            <span class="ct-review-label">Review</span>
            @if ($this->canRequestReview())
                <button type="button" class="ct-btn" wire:click="requestReview" wire:loading.attr="disabled">
                    Request review
                </button>
            @endif
            @if ($this->canReview())
                <button type="button" class="ct-btn" wire:click="accept" wire:loading.attr="disabled">
                    Accept
                </button>
                <button type="button" class="ct-btn" wire:click="reject" wire:loading.attr="disabled">
                    Reject
                </button>
            @endif
        </div>
    @endif

    <div class="ct-list">
        @forelse ($this->comments() as $comment)
            <div class="ct-comment">
                <div class="ct-avatar">{{ \Illuminate\Support\Str::initials($comment->user->name) }}</div>
                <div class="ct-box">
                    <div class="ct-box-header">
                        <span class="ct-author">{{ $comment->user->name }}</span>
                        <span class="ct-meta">commented {{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="ct-box-body">{{ $comment->text }}</div>
                </div>
            </div>
        @empty
            <p class="ct-empty">No comments yet.</p>
        @endforelse
    </div>

    @if ($this->canComment())
        <form class="ct-compose" wire:submit="addComment">
            <div class="ct-avatar">{{ \Illuminate\Support\Str::initials(auth()->user()->name) }}</div>
            <div class="ct-box ct-compose-box">
                <textarea
                    class="ct-textarea"
                    wire:model="text"
                    rows="3"
                    placeholder="Leave a comment…"
                ></textarea>
                <div class="ct-compose-footer">
                    @error('text')
                        <span class="ct-error">{{ $message }}</span>
                    @enderror
                    <button type="submit" class="ct-btn ct-btn-primary" wire:loading.attr="disabled">
                        Comment
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
