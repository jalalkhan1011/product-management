@extends('layouts.app')
@section('title', 'Edit Product')
@push('css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>
    <form action="{{ route('products.update', $product->id) }}" method="POST" class="bg-white p-4 rounded shadow max-w-md">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="block font-semibold">Product Name<span class="text-danger"> *</span></label>
            <input type="text" name="product_name" class="w-full border p-2 rounded"
                value="{{ old('product_name', $product->product_name) }}" required>
            @error('product_name')
                <span class="text-red-500 text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label class="block font-semibold">Description</label>
            <textarea name="description" class="w-full border p-2 rounded">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="block font-semibold">Price<span class="text-danger"> *</span></label>
            <input type="number" step="0.01" name="price" class="w-full border p-2 rounded"
                value="{{ old('price', $product->price) }}" required>
            @error('price')
                <span class="text-red-500 text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label class="block font-semibold">Categories<span class="text-danger"> *</span></label>
            <select name="categories[]" multiple class="w-full border p-2 rounded" id="categories" required>
                @foreach ($categories as $key => $cat)
                    <option value="{{ $key }}" {{ in_array($key, $selectedCategories) ? 'selected' : '' }}>
                        {{ $cat }}</option>
                @endforeach
            </select>
            @error('categories')
                <span class="text-red-500 text-danger">{{ $message }}</span>
            @enderror
        </div>
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection
@push('js')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#categories').select2({
                placeholder: "Choose categories",
                allowClear: true
            });
        });
    </script>
@endpush
