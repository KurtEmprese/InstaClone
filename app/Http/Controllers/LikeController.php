<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function store(Request $request, Post $post)
    {
        auth()->user()->likes()->firstOrCreate([
            'post_id' => $post->id
        ]);

        return response()->json([
            'success' => true,
            'liked' => true,
            'likes_count' => $post->likes()->count()
        ]);
    }

    public function destroy(Post $post)
    {
        $like = auth()->user()->likes()->where('post_id', $post->id)->first();

        $like?->delete();

        // RETURN JSON so JavaScript knows it succeeded
        return response()->json([
            'success' => true,
            'liked' => false,
            'likes_count' => $post->likes()->count()  // Get fresh count
        ]);
    }
}
