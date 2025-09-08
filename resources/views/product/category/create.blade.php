@extends('layouts.app')
@section('title', 'Add Category')
@section('content')
    <h1 class="text-2xl font-bold mb-3">Add Category</h1>
    <form action="{{ route('categories.store') }}" method="POST" class="bg-white p-4 rounded shadow max-w-md">
        @csrf
        <div class="mb-3">
            <label class="form-label">Category Name <span class="text-danger"> *</span></label>
            <input type="text" name="category_name" class="form-control" value="{{ old('category_name') }}" required>
            @error('category_name')
                <span class="text-red-500 text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
