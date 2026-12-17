@extends('layouts.master')

@section('title', 'QikchatsApp Feed')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <!-- Post Form Card -->
        @auth
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold text-primary">What's on your mind?</div>
                <div class="card-body">
                    <form action="{{ route('chats.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Choose Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <textarea name="content" rows="3" maxlength="280" class="form-control @error('content') is-invalid @enderror" placeholder="Share your thoughts..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary px-4">Post Chat</button>
                    </form>
                </div>
            </div>
        @else
            <div class="card shadow-sm mb-4 p-3 text-center bg-white">
                <p class="mb-0 text-muted">
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Log in</a> or 
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">register</a> to post a chat.
                </p>
            </div>
        @endauth

        <!-- Feed List -->
        <h4 class="mb-3 text-secondary">Recent Chats</h4>

        <!-- Search, Filter & Sort Bar -->
        <div class="card shadow-sm mb-3">
            <div class="card-body py-2">
                <form action="{{ route('chats.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input
                            type="text"
                            name="search"
                            class="form-control form-control-sm"
                            placeholder="Search chats..."
                            value="{{ request('search') }}"
                        >
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort" class="form-select form-select-sm">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Newest</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                        @if(request()->hasAny(['search', 'category', 'sort']))
                            <a href="{{ route('chats.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @forelse($chats as $chat)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="fw-bold text-dark">{{ $chat->user->name }}</span>
                            <span class="badge bg-secondary ms-2">{{ $chat->category->name }}</span>
                        </div>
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
                No chats posted yet. Be the first to share something!
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">
            {{ $chats->links() }}
        </div>

    </div>
</div>
@endsection