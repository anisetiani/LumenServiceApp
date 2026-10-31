<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    // GET /comments
    public function index()
    {
        $comments = Comment::OrderBy("id", "DESC")->paginate(10);

        return response()->json($comments, 200);
    }

    // GET /comments/{id}
    public function show($id)
    {
        $data = Comment::find($id);

        if (!$data) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        return response()->json($data, 200);
    }

    // POST /comments
    public function store(Request $request)
    {
        $this->validate($request, [
            'post_id' => 'required|integer',
            'user_id' => 'required|integer',
            'content' => 'required'
        ]);

        $data = Comment::create($request->all());

        return response()->json($data, 201);
    }

    // PUT /comments/{id}
    public function update(Request $request, $id)
    {
        $data = Comment::find($id);

        if (!$data) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $this->validate($request, [
            'post_id' => 'required|integer',
            'user_id' => 'required|integer',
            'content' => 'required'
        ]);

        $data->update($request->all());

        return response()->json($data, 200);
    }

    // DELETE /comments/{id}
    public function destroy($id)
    {
        $data = Comment::find($id);

        if (!$data) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        $data->delete();

        return response()->json(['message' => 'Comment deleted'], 200);
    }
}