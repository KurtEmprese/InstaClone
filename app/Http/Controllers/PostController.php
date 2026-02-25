<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $posts = Post::whereHas('user')
                 ->with('user', 'likes')
                 ->withCount('likes')
                 ->latest()
                 ->get();

        return view("home", compact("posts"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'caption' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png'
        ], [
            'image.required' => 'The image field is required.'
        ]);

        // store image in public/posts directory
        $imagePath = $request->file('image')->store('posts', 'public');

        // Create post
        Post::create([
            'user_id' => auth()->id(),
            'caption' => $validated['caption'] ?? null,
            'image_path' => $imagePath,
        ]);

        return redirect('/')->with('success','Your post has been created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'caption' => 'required|string|max:255',
        ]);

        $post->update($validated);

        return redirect('/')->with('success','Your post has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        Storage::disk('public')->delete($post->image_path);
        $post->delete();

        return redirect('/')->with('success','Your post has been deleted!');
    }
}
