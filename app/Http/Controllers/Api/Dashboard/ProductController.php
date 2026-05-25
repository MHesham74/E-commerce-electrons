<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Dashboard\Image;
use App\Models\Dashboard\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category', 'images'])->get();
        return $this->successResponse($products, 'Products have been retrieved successfully', 200);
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

        return $this->successResponse($product, 'product saved successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with(['category', 'images'])->find($id);
        if ($product) {
            return $this->successResponse($product, 'Product have been retrieved successfully', 200);
        }
        return $this->errorResponse(message: 'faild to load data', code: 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::find($id);
        if (empty($product)) {
            return $this->errorResponse('can not find this product', code: 404);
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
        return $this->successResponse($product, 'Product have been updated successfully', 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::with('images')->find($id);
        if (empty($product)) {
            return $this->errorResponse('can not find this product', code: 404);
        }
        if ($product->images) {
            foreach ($product->images  as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
        }
        $product->delete();

        return $this->successResponse(message: 'Product have been deleted successfully', code: 200);
    }
}
