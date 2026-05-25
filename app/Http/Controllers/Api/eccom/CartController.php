<?php

namespace App\Http\Controllers\Api\eccom;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    use ApiResponse;
    function index()
    {
        $user_id = Auth::guard('user-api')->id();
        $cart = Cart::where("user_id", $user_id)
            ->with(['product.category', 'product.images'])
            ->get();
        $total_amount = 0;
        foreach ($cart as $item) {
            $total_amount += $item->product->sale * $item->count;
        }
        return $this->successResponse([
            'cart items' => $cart,
            'total_amount' => $total_amount,
            'cart_count' => $cart->count(),
        ], 'Cart retrived Successfully');
    }
    function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'count'      => 'required|numeric|min:1',
        ]);
        $user_id = Auth::guard('user-api')->id();
        $product_id = $request->product_id;
        $quantity = $request->count;

        $cart = Cart::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->first();

        if ($cart) {
            $cart->count += $quantity;
            $cart->save();
            $message = 'Cart updated successfully!';
        } else {
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'count' => $quantity,
            ]);
            $message = 'Product added successfully!';
        }
        $user_cart = Cart::where('user_id', $user_id)->with(['product.images'])->get();

        $total_amount = 0;
        foreach ($user_cart as $item) {
            $total_amount += $item->product->sale * $item->count;
        }
        $cart_count = $user_cart->count();
        return $this->successResponse([
            'cart_items' => $user_cart,
            'total_amount' => number_format($total_amount, 2),
            'cart_count' => $cart_count,
        ], $message);
    }

    function destroy(string $id)
    {
        $cart_item = Cart::findOrFail($id);
        $cart_item->delete();

        $user_id = Auth::guard('user-api')->id();
        $cart_items = Cart::where('user_id', $user_id)->with('product.images')->get();
        $cart_count = $cart_items->count();
        $total_amount = 0;
        foreach ($cart_items as $item) {
            $total_amount += $item->product->sale * $item->count;
        }

        return $this->successResponse([
            'cart_items' => $cart_items,
            'total_amount' => number_format($total_amount, 2),
            'cart_count' => $cart_items->count(),
        ], 'Product deleted successfully');
    }
}
