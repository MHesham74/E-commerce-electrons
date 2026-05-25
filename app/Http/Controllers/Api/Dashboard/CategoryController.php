<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Category::all();
        return $this->successResponse($data, 'data retrevied successfully', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = new Category();
        $data->name = $request->name;
        $data->save();

        return $this->successResponse($data, 'category saved successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Category::find($id);
        if (!$data) {
            return $this->errorResponse(message: 'can not find this category', code: 404);
        }
        return $this->successResponse($data, 'category found successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Category::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not find this category', code: 404);
        }

        $data->name = $request->name;

        $data->save();

        return $this->successResponse($data, 'category updated successfully', 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Category::find($id);
        if (empty($data)) {
            return $this->errorResponse(message: 'can not find this category', code: 404);
        }
        $data->delete();
        return $this->successResponse(message: 'category deleted successfully', code: 200);
    }
}
