<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    // GET /categories
    public function index()
    {
        $categories = Category::OrderBy("id", "DESC")->paginate(10);

        return response()->json($categories, 200);
    }

    // GET /categories/{id}
    public function show($id)
    {
        $data = Category::find($id);

        if (!$data) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return response()->json($data, 200);
    }

    // POST /categories
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|max:100',
            'description' => 'nullable'
        ]);

        $data = Category::create($request->all());

        return response()->json($data, 201);
    }

    // PUT /categories/{id}
    public function update(Request $request, $id)
    {
        $data = Category::find($id);

        if (!$data) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $this->validate($request, [
            'name' => 'required|max:100',
            'description' => 'nullable'
        ]);

        $data->update($request->all());

        return response()->json($data, 200);
    }

    // DELETE /categories/{id}
    public function destroy($id)
    {
        $data = Category::find($id);

        if (!$data) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $data->delete();

        return response()->json(['message' => 'Category deleted'], 200);
    }
}