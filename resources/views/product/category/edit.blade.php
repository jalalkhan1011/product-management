@extends('layouts.app')
@section('title', 'Edit Category')
@section('content')
    <h1 class="text-2xl font-bold mb-3">Edit Category</h1>
    <form action="{{ route('categories.update', $category->id) }}" method="POST" class="bg-white p-4 rounded shadow max-w-md">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Category Name <span class="text-danger"> *</span></label>
            <input type="text" name="category_name" class="form-control"
                value="{{ old('category_name', $category->category_name) }}" required>
            @error('category_name')
                <span class="text-red-500 text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
