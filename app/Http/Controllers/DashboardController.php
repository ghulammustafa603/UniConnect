<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Application;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'Admin':
                $stats = [
                    'totalApplications' => Application::count(),
                    'pendingCount'      => Application::where('status', 'Pending')->count(),
                    'approvedCount'     => Application::where('status', 'Approved')->count(),
                    'rejectedCount'     => Application::where('status', 'Rejected')->count(),
                    'totalPosts'        => Post::count(),
                    'totalUsers'        => User::count(),
                ];
                return view('dashboard.admin', compact('user', 'stats'));
            case 'Alumni':
                return view('dashboard.alumni', compact('user'));
            case 'Student':
                return view('dashboard.student', compact('user'));
            default:
                // Fallback, though should not be reachable due to Enum constraint
                return redirect('/login');
        }
    }
}
