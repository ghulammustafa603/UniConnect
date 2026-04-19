<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Reply;
use App\Mail\ForumReplyNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ForumController extends Controller
{
    /**
     * Display a listing of the forum posts.
     * Satisfies N+1 by eager loading 'user' and 'replies'.
     */
    public function index()
    {
        $query = Post::with(['user'])->orderBy('created_at', 'desc');

        // Typo-Tolerant, Fuzzy Search Logic
        if (request()->filled('search')) {
            $search = request('search');
            $wildcardSearch = '%' . str_replace(' ', '%', $search) . '%';
            
            $query->where(function($q) use ($search, $wildcardSearch) {
                // Using category and content for forum search
                $q->where('category', 'like', $wildcardSearch)
                  ->orWhere('content', 'like', $wildcardSearch)
                  ->orWhereRaw('SOUNDEX(category) = SOUNDEX(?)', [$search]);
            });
        }

        $posts = $query->paginate(10);
        return view('forum.index', compact('posts'));
    }

    /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        return view('forum.create');
    }

    /**
     * Store a newly created post in storage.
     * Satisfies TC-09 (Create Post).
     */
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:100',
            'content'  => 'required|string|max:5000',
        ]);

        Post::create([
            'user_id'  => Auth::user()->user_id,
            'category' => $request->category,
            'content'  => $request->content,
        ]);

        return redirect()->route('forum.index')->with('success', 'Your discussion thread has been initiated.');
    }

    /**
     * Display the specified post along with threaded replies.
     * Satisfies N+1 by eager loading nested relationships.
     */
    public function show($id)
    {
        // Eager load nested replies and their authors
        $post = Post::with(['user', 'replies.user'])->findOrFail($id);
        return view('forum.show', compact('post'));
    }

    /**
     * Update the specified post in storage.
     * Strict ownership authorization (Author only).
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id !== Auth::user()->user_id) {
            abort(403, 'Unauthorized: You can only edit your own posts.');
        }

        $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $post->update(['content' => $request->content]);

        return redirect()->route('forum.show', $post->post_id)->with('success', 'Post content updated.');
    }

    /**
     * Remove the specified post from storage.
     * Authorization: Author or Admin override.
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id !== Auth::user()->user_id && Auth::user()->role !== 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $post->delete();

        return redirect()->route('forum.index')->with('success', 'Discussion post removed.');
    }

    /**
     * Store a new reply to a post.
     * Satisfies TC-10 (Reply to Post).
     */
    public function storeReply(Request $request, $postId)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $post = Post::findOrFail($postId);

        Reply::create([
            'post_id'   => $post->post_id,
            'user_id'   => Auth::user()->user_id,
            'message'   => $request->message,
            'timestamp' => now(),
        ]);

        $post->increment('replies_count');

        // ── Synchronous Email Notification ──
        // Notify the original post author (skip if replying to own post)
        $postAuthor = $post->user;
        $currentUser = Auth::user();

        if ($postAuthor && $postAuthor->user_id !== $currentUser->user_id) {
            try {
                Mail::to($postAuthor->email)->send(
                    new ForumReplyNotification($post, $currentUser, $request->message)
                );
            } catch (\Exception $e) {
                Log::error('Forum Reply Email Failed: ' . $e->getMessage());
                // Don't block the reply from being saved
            }
        }

        return redirect()->route('forum.show', $postId)->with('success', 'Your reply has been added.');
    }

    /**
     * Remove a reply from storage.
     * Authorization: Author or Admin override.
     */
    public function destroyReply($id)
    {
        $reply = Reply::with('post')->findOrFail($id);

        if ($reply->user_id !== Auth::user()->user_id && Auth::user()->role !== 'Admin') {
            abort(403, 'Unauthorized action.');
        }

        $post = $reply->post;
        $reply->delete();

        if ($post) {
            $post->decrement('replies_count');
        }

        return back()->with('success', 'Reply removed.');
    }
}
