<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        // View all users except oneself to prevent accidental self-lockout
        $users = User::where('user_id', '!=', auth()->user()->user_id)->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:Student,Alumni,Admin',
        ]);

        $user = User::findOrFail($id);
        
        // Security constraint: We ONLY allow updating the role. Password and email remain locked.
        $user->update([
            'role' => $request->role,
        ]);

        return back()->with('success', "User ({$user->name}) role updated to {$request->role}.");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete(); // This cascades and deletes posts/applications.

        return back()->with('success', 'User account permanently removed.');
    }
}
