<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class AdminApplicationController extends Controller
{
    /**
     * Display a listing of all student scholarship applications.
     * Satisfies N+1 by eager loading nested relationships.
     */
    public function index()
    {
        $applications = Application::with(['user', 'scholarship.university'])
            ->orderBy('application_date', 'desc')
            ->paginate(20);

        return view('admin.applications.index', compact('applications'));
    }

    /**
     * Set the application status to 'Approved'.
     */
    public function approve($id)
    {
        $application = Application::findOrFail($id);
        $application->update(['status' => 'Approved']);

        return back()->with('success', "Application #{$id} for {$application->user->name} has been APPROVED.");
    }

    /**
     * Set the application status to 'Rejected'.
     */
    public function reject($id)
    {
        $application = Application::findOrFail($id);
        $application->update(['status' => 'Rejected']);

        return back()->with('success', "Application #{$id} for {$application->user->name} has been REJECTED.");
    }
}
