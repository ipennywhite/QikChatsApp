@extends('layouts.master')

@section('title', 'View Chat - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="mb-3">
            <a href="{{ route('chats.index') }}" class="text-decoration-none text-secondary">&larr; Back to Feed</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="fw-bold text-dark fs-5">{{ $chat->user->name }}</span>
                        <span class="badge bg-secondary ms-2">{{ $chat->category->name }}</span>
                    </div>
                    <small class="text-muted" title="{{ $chat->created_at->format('M d, Y g:i A') }}">
                        {{ $chat->created_at->diffForHumans() }}
                    </small>
                </div>

                <p class="card-text text-break fs-5 mb-4">{{ $chat->content }}</p>

                @if($chat->updated_at->ne($chat->created_at))
                    <p class="text-muted small mb-3">
                        <em>Edited {{ $chat->updated_at->diffForHumans() }}</em>
                    </p>
                @endif

                @if($chat->user_id === Auth::id())
                    <div class="d-flex gap-2 border-top pt-3">
                        <a href="{{ route('chats.edit', $chat->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('chats.destroy', $chat->id) }}" method="POST" onsubmit="return confirm('Delete this chat?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <!-- Comments / Replies Section -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-white fw-bold text-secondary">
                Replies ({{ $chat->comments->count() }})
            </div>
            <div class="card-body">

                @auth
                    <form action="{{ route('comments.store', $chat->id) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="mb-2">
                            <textarea
                                name="body"
                                rows="2"
                                class="form-control @error('body') is-invalid @enderror"
                                placeholder="Write a reply..."
                                maxlength="500"
                                required
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary px-3">Post Reply</button>
                    </form>
                @else
                    <p class="small text-muted mb-3">
                        <a href="{{ route('login') }}">Log in</a> to post a reply.
                    </p>
                @endauth

                @forelse($chat->comments->sortByDesc('created_at') as $comment)
                    <div class="border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small text-dark">{{ $comment->user->name }}</span>
                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-2 text-break">{{ $comment->body }}</p>

                        @if($comment->user_id === Auth::id())
                            <div class="d-flex gap-2">
                                <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Delete this reply?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Delete</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted small mb-0">No replies yet. Be the first to reply!</p>
                @endforelse

            </div>
        </div>
    </div>
</div>
@endsection