<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('categories')->paginate(10);

        return view('product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::pluck('category_name', 'id')->all();

        return view('product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:100',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'categories' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->all();
            $product = Product::create($data);

            $product->categories()->attach($request->categories);
            DB::commit();

            return redirect()->route('products.index')->with('success', 'Product created successfully.');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return back()->with('error', 'Something went wrong!. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::pluck('category_name', 'id')->all();
        $selectedCategories = $product->categories->pluck('id')->toArray();

        return view('product.edit', compact('categories', 'product', 'selectedCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_name' => 'required|string|max:100',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'categories' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->all();
            $product->update($data);

            $product->categories()->attach($request->categories);
            DB::commit();

            return redirect()->route('products.index')->with('success', 'Product updated successfully.');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return back()->with('error', 'Something went wrong!. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        DB::beginTransaction();
        try {
            $product->delete();
            DB::commit();

            return redirect()->route('products.index')->with('error', 'Product updated successfully.');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return back()->with('error', 'Something went wrong!. Please try again.');
        }
    }

    public function product()
    {
        $products = Product::with('categories')->paginate(10);

        return view('welcome', compact('products'));
    }
}
