@extends('layouts.master')

@section('title', $category->name . ' - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0 text-secondary">{{ $category->name }}</h4>
                <small class="text-muted">{{ $chats->total() }} {{ Str::plural('chat', $chats->total()) }} in this category</small>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">Back to Categories</a>
        </div>

        @forelse($chats as $chat)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark">{{ $chat->user->name }}</span>
                        <small class="text-muted">{{ $chat->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="card-text text-break mb-3">{{ $chat->content }}</p>

                    <div class="d-flex gap-2">
                        <a href="{{ route('chats.show', $chat->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        @if($chat->user_id === Auth::id())
                            <a href="{{ route('chats.edit', $chat->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('chats.destroy', $chat->id) }}" method="POST" onsubmit="return confirm('Delete this chat?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card shadow-sm p-4 text-center text-muted">
                No chats in this category yet.
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">
            {{ $chats->links() }}
        </div>

    </div>
</div>
@endsection