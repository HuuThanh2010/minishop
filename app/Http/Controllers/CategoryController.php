<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'success' => true,
            'message' => 'Categories retrieved',
            'data' => CategoryResource::collection($categories),
        ]);
    }

    public function show($id)
    {
        $category = Category::find($id);
        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
                'data' => (object) [],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Category retrieved',
            'data' => new CategoryResource($category),
        ]);
    }
}
