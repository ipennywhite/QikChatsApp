@extends('layouts.master')

@section('title', 'Search Chats - QikchatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 text-secondary">Search Chats</h4>
            <a href="{{ route('chats.index') }}" class="btn btn-sm btn-outline-secondary">Back to Feed</a>
        </div>

        <!-- Combined Search Form -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('chats.search') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="q" class="form-label small text-muted mb-1">Post Text</label>
                        <input
                            type="text"
                            name="user"
                            id="user"
                            class="form-control form-control-sm"
                            placeholder="Search in chat..."
                            value="{{ request('user') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label for="user_id" class="form-label small text-muted mb-1">Author</label>
                        <select name="user_id" id="user_id" class="form-select form-select-sm">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="category" class="form-label small text-muted mb-1">Category</label>
                        <select name="category" id="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="sort" class="form-label small text-muted mb-1">Sort</label>
                        <select name="sort" id="sort" class="form-select form-select-sm">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Newest</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-sm btn-primary px-4">Search</button>
                        <a href="{{ route('chats.search') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Summary Header -->
        @php
            $search = trim((string) request('search'));
            $total = $chats->total();
        @endphp

        <div class="mb-3 text-muted small">
            Found <strong>{{ $total }}</strong> {{ Str::plural('chat', $total) }}
            @if($search !== '')
                matching "<strong>{{ $search }}</strong>"
            @endif
        </div>

        <!-- Results List -->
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

                    <p class="card-text text-break mb-3">
                        @if($search !== '')
                            {!! preg_replace('/(' . preg_quote(e($search), '/') . ')/i', '<mark>$1</mark>', e($chat->content)) !!}
                        @else
                            {{ $chat->content }}
                        @endif
                    </p>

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
                No chats matched your search filters. Try clearing one of the fields above.
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">
            {{ $chats->links() }}
        </div>

    </div>
</div>
@endsection