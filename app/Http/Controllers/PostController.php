<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('forum.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:5000',
            'category' => 'required|string|max:100', // Dynamic category input as requested (no hardcoding)
        ]);

        $post = Post::create([
            'user_id' => Auth::user()->user_id,
            'content' => $request->content,
            'category' => $request->category,
        ]);

        return redirect()->route('forum.index')->with('success', 'Your post has been published.');
    }

    public function show($id)
    {
        $post = Post::with(['user', 'replies.user'])->findOrFail($id);
        return view('forum.show', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id !== Auth::user()->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $post->update([
            'content' => $request->content,
        ]);

        return redirect()->route('forum.show', $post->post_id)->with('success', 'Post updated successfully.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id !== Auth::user()->user_id && Auth::user()->role !== 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $post->delete();

        return redirect()->route('forum.index')->with('success', 'Post deleted.');
    }
}
