<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = User::where('user_id', '!=', auth()->user()->user_id);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users', 'search'));
    }



    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete(); // This cascades and deletes posts/applications.

        return back()->with('success', 'User account permanently removed.');
    }
}
