@extends('layouts.master')

@section('title', 'Create Chat - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-primary">Create a New Chat</div>
            <div class="card-body">
                <form action="{{ route('chats.store') }}" method="POST">
                    @csrf
                    @include('chats._form', ['buttonText' => 'Post Chat'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection