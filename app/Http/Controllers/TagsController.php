<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagsController extends Controller
{
    // GET /tags
    public function index()
    {
        $tags = Tag::OrderBy("id", "DESC")->paginate(10);

        return response()->json($tags, 200);
    }

    // GET /tags/{id}
    public function show($id)
    {
        $data = Tag::find($id);

        if (!$data) {
            return response()->json(['message' => 'Tag not found'], 404);
        }

        return response()->json($data, 200);
    }

    // POST /tags
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|max:50'
        ]);

        $data = Tag::create($request->all());

        return response()->json($data, 201);
    }

    // PUT /tags/{id}
    public function update(Request $request, $id)
    {
        $data = Tag::find($id);

        if (!$data) {
            return response()->json(['message' => 'Tag not found'], 404);
        }

        $this->validate($request, [
            'name' => 'required|max:50'
        ]);

        $data->update($request->all());

        return response()->json($data, 200);
    }

    // DELETE /tags/{id}
    public function destroy($id)
    {
        $data = Tag::find($id);

        if (!$data) {
            return response()->json(['message' => 'Tag not found'], 404);
        }

        $data->delete();

        return response()->json(['message' => 'Tag deleted'], 200);
    }
}