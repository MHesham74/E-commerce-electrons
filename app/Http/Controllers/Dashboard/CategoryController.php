<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Dashboard\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Category::all();
        return view('dashboard.category.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.category.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $data = new Category;
        $data->name = $request->name;

        $data->save();
        return redirect()->route('category.index')->with(['success' => 'Category added successfuly']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Category::find($id);
        if (empty($data)) {
            return redirect()->route('category.index')->with(['error' => 'can not find this category']);
        }
        return view('dashboard.category.edit', ['data' => $data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCategoryRequest $request, string $id)
    {
        $data = Category::find($id);
        if (empty($data)) {
            return redirect()->route('category.index')->with(['error' => 'can not find this category']);
        }

        $data->name = $request->name;

        $data->save();

        return redirect()->route('category.index')->with(['success' => 'Category updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Category::find($id);
        if (empty($data)) {
            return redirect()->route('category.index')->with(['error' => 'can not find this category']);
        }
        $data->delete();
        return redirect()->route('category.index')->with(['success' => 'Category deleted successfully']);
    }
}
