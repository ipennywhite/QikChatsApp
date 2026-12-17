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
    </div>
</div>
@endsection