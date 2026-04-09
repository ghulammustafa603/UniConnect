<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * Displays a list of all applications for the authenticated student.
     */
    public function index()
    {
        $user = Auth::user();
        // Load applications along with the associated scholarship info
        $applications = Application::with('scholarship.university')
                            ->where('user_id', $user->user_id)
                            ->orderBy('application_date', 'desc')
                            ->get();

        return view('applications.index', compact('applications'));
    }

    /**
     * Store a newly created application.
     */
    public function store(Request $request)
    {
        $request->validate([
            'scholarship_id' => 'required|exists:scholarships,scholarship_id'
        ]);

        $user = Auth::user();

        // Ensure user hasn't already applied
        $existing = Application::where('user_id', $user->user_id)
                               ->where('scholarship_id', $request->scholarship_id)
                               ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already applied for this scholarship.');
        }

        Application::create([
            'user_id' => $user->user_id,
            'scholarship_id' => $request->scholarship_id,
            'status' => 'Pending'
        ]);

        return redirect()->route('applications.index')->with('success', 'Application submitted successfully! Your status is currently Pending.');
    }
}
