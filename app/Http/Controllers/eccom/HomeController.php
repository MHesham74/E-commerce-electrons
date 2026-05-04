<?php

namespace App\Http\Controllers\eccom;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'images'])->get();
        return view('eccom.index', ['products' => $products]);
    }
    public function search(Request $request)
    {
        $query = $request->query('query');
        if (!empty($query)) {
            $result = Product::where('name', 'LIKE', '%' . $query . '%')
                ->with(['images', 'category'])
                ->get();
        } else {
            $result = Product::with(['images', 'category'])->get();
        }
        return response()->json($result);
    }
    public function about()
    {
        return view('eccom.about-us');
    }
    public function contact()
    {
        return view('eccom.contact');
    }

    public function faq()
    {
        return view('eccom.faq');
    }

    public function mailSuccess()
    {
        return view('eccom.mail-success');
    }

    public function notFound()
    {
        return view('eccom.404');
    }
    public function gridSidebar()
    {
        return view('eccom.blog-grid-sidebar');
    }

    public function single()
    {
        return view('eccom.blog-single');
    }

    public function singleSidebar()
    {
        return view('eccom.blog-single-sidebar');
    }
}
