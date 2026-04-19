<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shortlist;
use Illuminate\Support\Facades\Auth;

class ShortlistController extends Controller
{
    /**
     * Display the distinct sections of user shortlists.
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch shortlists mapped to this user and load the polymorphic entities
        $shortlists = $user->shortlists()->with('shortlistable')->get();

        // Extract the underlying models into distinct collections
        $universities = $shortlists->where('shortlistable_type', 'App\Models\University')->pluck('shortlistable');
        $scholarships = $shortlists->where('shortlistable_type', 'App\Models\Scholarship')->pluck('shortlistable');
        $posts = $shortlists->where('shortlistable_type', 'App\Models\Post')->pluck('shortlistable');

        return view('shortlist.index', compact('universities', 'scholarships', 'posts'));
    }

    /**
     * Toggle the shortlist status for a given model.
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'shortlistable_id' => 'required',
            'shortlistable_type' => 'required|string',
        ]);

        $user = Auth::user();
        
        $shortlist = Shortlist::where('user_id', $user->user_id)
            ->where('shortlistable_id', $request->shortlistable_id)
            ->where('shortlistable_type', $request->shortlistable_type)
            ->first();

        if ($shortlist) {
            $shortlist->delete(); // Remove if already shortlisted
            $message = 'Removed from your shortlist.';
        } else {
            Shortlist::create([
                'user_id' => $user->user_id,
                'shortlistable_id' => $request->shortlistable_id,
                'shortlistable_type' => $request->shortlistable_type,
            ]); // Add if not
            $message = 'Added to your shortlist!';
        }

        return back()->with('success', $message);
    }
}
