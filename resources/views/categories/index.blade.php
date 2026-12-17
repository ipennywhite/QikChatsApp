@extends('layouts.master')

@section('title', 'Categories - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 text-secondary">Categories</h4>
            @auth
                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm px-3">+ New Category</a>
            @endauth
        </div>

        <div class="card shadow-sm">
            <div class="list-group list-group-flush">
                @forelse($categories as $category)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <a href="{{ route('categories.show', $category->id) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $category->name }}
                            </a>
                            <span class="badge bg-secondary ms-2">{{ $category->chats_count }} {{ Str::plural('chat', $category->chats_count) }}</span>
                            <div class="small text-muted">Slug: {{ $category->slug }}</div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            @auth
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted">
                        No categories found.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection