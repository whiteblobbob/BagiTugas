<div>
    <x-filament::section :heading="'Comments (' . $this->comments()->count() . ')'">
        <div class="bt-comments">
            @if ($this->canRequestReview() || $this->canReview())
                <div class="bt-review-bar">
                    <span class="bt-review-label">Review</span>

                    <div class="bt-review-actions">
                        @if ($this->canRequestReview())
                            <x-filament::button
                                color="gray"
                                size="sm"
                                type="button"
                                wire:click="requestReview"
                                wire:loading.attr="disabled"
                            >
                                Request review
                            </x-filament::button>
                        @endif

                        @if ($this->canReview())
                            <x-filament::button
                                color="success"
                                size="sm"
                                type="button"
                                wire:click="accept"
                                wire:loading.attr="disabled"
                            >
                                Accept
                            </x-filament::button>

                            <x-filament::button
                                color="danger"
                                outlined
                                size="sm"
                                type="button"
                                wire:click="reject"
                                wire:loading.attr="disabled"
                            >
                                Reject
                            </x-filament::button>
                        @endif
                    </div>
                </div>
            @endif

            <div class="bt-comment-list">
                @forelse ($this->comments() as $comment)
                    <div class="bt-comment">
                        <div class="bt-avatar">{{ \Illuminate\Support\Str::initials($comment->user->name) }}</div>

                        <div class="bt-comment-box">
                            <div class="bt-comment-header">
                                <span class="bt-author">{{ $comment->user->name }}</span>
                                <span class="bt-meta">commented {{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="bt-comment-body">{{ $comment->text }}</div>
                        </div>
                    </div>
                @empty
                    <p class="bt-empty">No comments yet.</p>
                @endforelse
            </div>

            @if ($this->canComment())
                <form class="bt-compose" wire:submit="addComment">
                    <div class="bt-avatar">{{ \Illuminate\Support\Str::initials(auth()->user()->name) }}</div>

                    <div class="bt-compose-box">
                        <textarea
                            class="bt-textarea"
                            wire:model="text"
                            rows="3"
                            placeholder="Leave a comment…"
                            aria-label="Leave a comment"
                        ></textarea>

                        <div class="bt-compose-footer">
                            @error('text')
                                <span class="bt-error">{{ $message }}</span>
                            @enderror

                            <x-filament::button type="submit" size="sm" wire:loading.attr="disabled">
                                Comment
                            </x-filament::button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </x-filament::section>
</div>
