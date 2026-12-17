@extends('layouts.master')

@section('title', 'Logged Out - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm text-center">
            <div class="card-body p-4 p-md-5">
                <h4 class="card-title fw-bold text-primary mb-3">You've Been Logged Out</h4>
                <p class="text-muted mb-4">
                    Thanks for stopping by QikChatsApp. Your session has been safely ended.
                </p>

                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-primary">Log In Again</a>
                    <a href="{{ route('chats.index') }}" class="btn btn-outline-secondary">Back to Feed</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection