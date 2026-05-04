<?php

namespace App\Http\Controllers\eccom;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Product;

class ProductController extends Controller
{
    public function showProduct(string $id)
    {
        $product = Product::with(['category', 'images'])->findOrFail($id);
        return view('eccom.product-details', ['product' => $product]);
    }
    public function productGrids()
    {
        return view('eccom.product-grids');
    }

    public function productList()
    {
        return view('eccom.product-list');
    }
}
