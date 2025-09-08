@extends('layouts.app')

{{-- @extends('layouts.app')
@section('content')
<div class="container mx-auto px-4">
    <h1 class="text-2xl font-bold my-4">{{ isset($product) ? 'Edit' : 'Add' }} Product</h1>

    <form action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}" method="POST" class="max-w-lg bg-white p-4 rounded shadow">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div class="mb-4">
            <label class="block mb-1">Name</label>
            <input type="text" name="name" value="{{ $product->name ?? old('name') }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="w-full border p-2 rounded">{{ $product->description ?? old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Price</label>
            <input type="number" step="0.01" name="price" value="{{ $product->price ?? old('price') }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Categories</label>
            <select name="categories[]" multiple class="w-full border p-2 rounded">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" 
                        @if(isset($product) && $product->categories->contains($cat->id)) selected @endif>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>
@endsection --}}