@extends('layouts.master')

@section('title', 'Edit Category - QikChatsApp')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-primary">Edit Category</div>
            <div class="card-body">
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('categories._form', ['buttonText' => 'Update Category'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection