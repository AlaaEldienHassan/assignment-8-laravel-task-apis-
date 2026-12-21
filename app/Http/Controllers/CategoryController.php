<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //

    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'message' => 'no data found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => 'category retrieved successfully',
            'data' => $category
        ], 200);


    }

    public function store(request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string']
        ]);

        $category = Category::create($data);

        return response()->json([
            'message' => 'add category success',
            'data' => $category
        ], 201);

    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                'message' => 'no data found',
                'data' => null
            ], 404);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['sometimes', 'nullable', 'string']
        ]);

        $category->update($data);

        return response()->json([
            'message' => 'update category success',
            'data' => $category
        ], 200);


    }

    public function destroy($id)
    {

        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                'message' => 'no data found',
                'data' => null
            ], 404);
        }

        $category->delete();



        return response()->json([
            'message' => 'category deleted successfully',
            'data' => $category
        ], 200);
    }

}