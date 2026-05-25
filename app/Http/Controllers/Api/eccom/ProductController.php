<?php

namespace App\Http\Controllers\Api\eccom;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $products = Product::with(['category', 'images'])->paginate(10);

        return $this->successResponse($products, 'Products have been retrieved successfully', 200);
    }
    public function show(string $id)
    {
        $product = Product::with(['category', 'images'])->find($id);
        if ($product) {
            return $this->successResponse($product, 'Product have been retrieved successfully', 200);
        }
        return $this->errorResponse(message: 'faild to load data', code: 404);
    }
    public function search(Request $request)
    {
        $keyword = $request->query('keyword');

        if (!$keyword) {
            return $this->errorResponse(message: 'Please provide a search keyword', code: 400);
        }

        $products = Product::with(['category', 'images'])->where('name', 'LIKE', '%' . $keyword . '%')->paginate(10);
        return $this->successResponse($products, 'Search results retrieved successfully');
    }
}
