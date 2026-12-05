<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    /* ===== Tantangan Relationship ===== */

    // POST /posts/{postId}/comments (harus login)
    public function storeByPost(Request $request, $postId)
    {
        $post = Post::find($postId);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $this->validate($request, [
            'content' => 'required|min:3'
        ]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::user()->id,
            'content' => $request->input('content'),
        ]);

        $comment->load(['user' => function ($query) {
            $query->select('id', 'name');
        }]);

        return response()->json($comment, 201);
    }

    // GET /public/post/{postId}/comments (public)
    public function indexByPost($postId)
    {
        $post = Post::find($postId);

        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $comments = Comment::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])
            ->where('post_id', $postId)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json([
            'post_id'     => (int) $postId,
            'total_count' => $comments->count(),
            'data'        => $comments,
        ], 200);
    }
}