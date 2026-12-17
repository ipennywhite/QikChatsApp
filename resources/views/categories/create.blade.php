@extends('layouts.master')

@section('title', 'Create Category - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-primary">Create a New Category</div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    @include('categories._form', ['buttonText' => 'Create Category'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection