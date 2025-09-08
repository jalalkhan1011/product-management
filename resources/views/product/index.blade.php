@extends('layouts.app')
@section('title', 'Products')
@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Products</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white table table-bordered rounded shadow border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Price</th>
                    <th class="p-2 border">Categories</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $i=0; @endphp
                @foreach ($products as $product)
                    <tr class="border-b">
                        <td class="p-2">{{ ++$i }}</td>
                        <td class="p-2">{{ $product->product_name ?? '' }}</td>
                        <td class="p-2">${{ $product->price ?? 0.0 }}</td>
                        <td class="p-2">
                            @foreach ($product->categories as $cat)
                                <span
                                    class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">{{ $cat->category_name }}</span>
                            @endforeach
                        </td>
                        <td class="p-2">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-info text-white">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="text-red-500 btn btn-sm btn-danger"
                                    onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->withQueryString()->links() }}</div>
@endsection
