@extends('layouts.master')

@section('title', $category->name . ' - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="mb-3">
            <a href="{{ route('categories.index') }}" class="text-decoration-none text-secondary">&larr; Back to Categories</a>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 fw-bold text-dark">{{ $category->name }}</h4>
            @auth
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary">Edit Category</a>
            @endauth
        </div>

        @forelse($category->chats as $chat)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark">{{ $chat->user->name }}</span>
                        <small class="text-muted">{{ $chat->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="card-text text-break mb-0">{{ $chat->content }}</p>
                </div>
            </div>
        @empty
            <div class="card shadow-sm p-4 text-center text-muted">
                No chats in this category yet.
            </div>
        @endforelse
    </div>
</div>
@endsection