@extends('layouts.master')

@section('title', 'Edit Chat - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-primary">Edit Chat</div>
            <div class="card-body">
                <form action="{{ route('chats.update', $chat->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('chats._form', ['buttonText' => 'Update Chat'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection