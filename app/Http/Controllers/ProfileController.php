<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'nullable|string|max:100',
            'program_interest' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user->update([
            'name' => $request->name,
            'country' => $request->country,
            'program_interest' => $request->program_interest,
            'bio' => $request->bio,
        ]);

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully.');
    }
}
