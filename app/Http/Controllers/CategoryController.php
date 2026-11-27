<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'hourly_rate' => 'required|integer|min:0',
        ]);

        return response()->json(Category::create($data), 201);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:100',
            'hourly_rate' => 'sometimes|integer|min:0',
        ]);
        $category->update($data);

        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        if ($category->devices()->where('status', 'busy')->exists()) {
            return response()->json(['message' => 'این دسته دستگاه در حال اجاره دارد.'], 422);
        }
        $category->delete();

        return response()->json(['ok' => true]);
    }
}
