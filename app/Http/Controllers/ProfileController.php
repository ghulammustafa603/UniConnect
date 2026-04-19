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
        $universities = \App\Models\University::orderBy('name')->get();
        return view('profile.edit', compact('user', 'universities'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'nullable|string|max:100',
            'program_interest' => 'nullable|string|max:255',
            'cgpa' => 'nullable|numeric|min:0|max:4.00',
            'family_income' => 'nullable|integer|min:0',
            'university_id' => 'nullable|integer|exists:universities,university_id',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user->update([
            'name' => $request->name,
            'country' => $request->country,
            'program_interest' => $request->program_interest,
            'cgpa' => $request->cgpa,
            'family_income' => $request->family_income,
            'university_id' => $request->university_id,
            'bio' => $request->bio,
        ]);

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully.');
    }
}
