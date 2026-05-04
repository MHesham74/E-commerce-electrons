<?php

namespace App\Http\Controllers\eccom;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CartController extends Controller
{
    function view_cart()
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cart = Cart::where("user_id", $user_id)
                ->with(['product.category', 'product.images'])
                ->get();
            $total_amount = 0;
            foreach ($cart as $item) {
                $total_amount += $item->product->sale * $item->count;
            }
            return view('eccom.cart', ['cart' => $cart, 'total_amount' => $total_amount]);
        } else {
            return redirect()->route('user.login');
        }
    }
    function add_to_cart(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => 401,
                'message' => 'Please login to add products to cart'
            ], 401);
        }

        $user_id = Auth::id();
        $product_id = $request->product_id;
        $quantity = $request->quantity;

        $cart = Cart::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->first();

        if ($cart) {
            $cart->count += $quantity;
            $cart->save();
            $message = 'Cart updated successfully!';
            $data = $cart;
        } else {
            $data = Cart::create([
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
        return response()->json([
            'status' => 200,
            'message' => $message,
            'cart_items' => $user_cart,
            'total_amount' => number_format($total_amount, 2),
            'cart_count' => $cart_count,
        ]);
    }

    function delete_cart_item(string $id)
    {
        $cart_item = Cart::findOrFail($id);

        $cart_item->delete();

        $cart_items = Cart::where('user_id', Auth::id())->with('product.images')->get();
        $cart_count = $cart_items->count();
        $total_amount = 0;
        foreach ($cart_items as $item) {
            $total_amount += $item->product->sale * $item->count;
        }

        return response()->json([
            'status' => 200,
            'message' => "proudct deleted",
            'cart_items' => $cart_items,
            'total_amount' => number_format($total_amount, 2),
            'cart_count' => $cart_count,
        ]);
    }
    public function checkout()
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cart = Cart::where("user_id", $user_id)
                ->with(['product.category', 'product.images'])
                ->get();
            $total_amount = 0;
            foreach ($cart as $item) {
                $total_amount += $item->product->sale * $item->count;
            }
            return view('eccom.checkout', ['cart' => $cart, 'total_amount' => $total_amount]);
        } else {
            return redirect()->route('user.login');
        }
    }
}
