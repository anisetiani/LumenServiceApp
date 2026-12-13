<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostImagesController extends Controller
{
    /**
     * Upload image untuk sebuah post (harus login).
     * Hanya pemilik post atau admin yang boleh.
     */
    public function store(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        $user = Auth::user();

        if ($post->user_id != $user->id && $user->role != 'admin') {
            return response()->json(['message' => 'You are unauthorized'], 403);
        }

        $this->validate($request, [
            'image' => 'required|image|max:2048',
        ]);

        // hapus image yang sebelumnya
        if ($post->image) {
            $current_image_path = storage_path('uploads/image_post') . '/' . $post->image;
            if (file_exists($current_image_path)) {
                unlink($current_image_path);
            }
        }

        // nama image: {post_id}_{timestamp}.{ekstensi}
        $file = $request->file('image');
        $imageName = $post->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(storage_path('uploads/image_post'), $imageName);

        $post->image = $imageName;
        $post->save();

        return response()->json($post, 200);
    }

    /**
     * Tampilkan image post (public).
     */
    public function show($imageName)
    {
        $imagePath = storage_path('uploads/image_post') . '/' . basename($imageName);

        if (file_exists($imagePath)) {
            return response(file_get_contents($imagePath), 200)
                ->header('Content-Type', mime_content_type($imagePath));
        }

        return response()->json(['message' => 'Image not found'], 404);
    }
}