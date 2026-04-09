<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Reply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReplyController extends Controller
{
    public function store(Request $request, $postId)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $post = Post::findOrFail($postId);

        Reply::create([
            'post_id' => $post->post_id,
            'user_id' => Auth::user()->user_id,
            'message' => $request->message,
        ]);

        // Increment reply count
        $post->increment('replies_count');

        return redirect()->route('forum.show', $postId)->with('success', 'Reply added successfully.');
    }

    public function destroy($id)
    {
        $reply = Reply::with('post')->findOrFail($id);

        if ($reply->user_id !== Auth::user()->user_id && Auth::user()->role !== 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $post = collect([$reply->post])->first();
        $reply->delete();
        
        if ($post) {
            $post->decrement('replies_count');
        }

        return back()->with('success', 'Reply removed.');
    }
}
