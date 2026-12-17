@extends('layouts.master')

@section('title', 'Edit Reply - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-primary">Edit Reply</div>
            <div class="card-body">
                <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="body" class="form-label">Reply</label>
                        <textarea
                            name="body"
                            id="body"
                            rows="3"
                            class="form-control @error('body') is-invalid @enderror"
                            maxlength="500"
                            required
                        >{{ old('body', $comment->body) }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary px-4">Update Reply</button>
                        <a href="{{ route('chats.show', $comment->chat_id) }}" class="text-decoration-none text-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection