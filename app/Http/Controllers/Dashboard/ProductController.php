<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Dashboard\Category;
use App\Models\Dashboard\Image;
use App\Models\Dashboard\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $products = Product::with(['category', 'images'])->get();
        return view('dashboard.product.index', ['data' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('dashboard.product.add', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {

        $product = new Product;
        $product->name = $request->name;
        $product->price = $request->price;
        $product->sale = $request->sale;
        $product->count = $request->count;
        $product->category_id = $request->category_id;

        $product->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads', 'public');
                $imageModel = new Image;
                $imageModel->image_path = $path;
                $imageModel->product_id = $product->id;
                $imageModel->save();
            }
        }


        return redirect()->route('product.index')->with(['success' => 'product added successfully']);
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
    public function edit(string $id)
    {
        $product = Product::find($id);
        if (empty($product)) {
            return redirect()->route('product.index')->with(['error' => 'can not find this product']);
        }
        $categories = Category::all();
        return view('dashboard.product.edit', ['categories' => $categories, 'data' => $product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {


        $product = Product::find($id);
        if (empty($product)) {
            return redirect()->route('product.index')->with(['error' => 'can not find this product']);
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->sale = $request->sale;
        $product->count = $request->count;
        $product->category_id = $request->category_id;
        $product->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads', 'public');
                $imageModel = new Image;
                $imageModel->image_path = $path;
                $imageModel->product_id = $product->id;
                $imageModel->save();
            }
        }

        return redirect()->route('product.index')->with(['success' => 'product updated successfully']);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::with('images')->find($id);
        if (empty($product)) {
            return redirect()->route('product.index')->with(['error' => 'can not find this product']);
        }
        if ($product->images) {
            foreach ($product->images  as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
        }
        $product->delete();

        return redirect()->route('product.index')->with(['success' => 'product deleted successfully']);
    }
}
