<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\User;
use App\Mail\NewUniversityAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminUniversityController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = University::query();

        // Standard Search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('country', 'LIKE', "%{$search}%");
            });
        }

        // Advanced Filters (Matching Normal User)
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('program')) {
            $query->where('programs', 'like', '%' . $request->program . '%');
        }

        if ($request->filled('ranking_max')) {
            $query->where('ranking', '<=', $request->ranking_max);
        }

        $countries = University::distinct()->orderBy('country')->pluck('country');
        $universities = $query->paginate(20)->withQueryString();

        return view('admin.universities.index', compact('universities', 'search', 'countries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'ranking' => 'required|integer',
            'programs' => 'required|string',
            'website' => 'required|url',
        ]);

        $university = University::create($data);

        // ── Synchronous Email: Alert all Students ──
        $this->notifyStudents($university);

        return back()->with('success', 'University added manually. Email alerts sent to all students!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'ranking' => 'required|integer',
            'programs' => 'required|string',
            'website' => 'required|url',
        ]);

        $university = University::findOrFail($id);
        $university->update($data);

        return back()->with('success', 'University details updated.');
    }

    public function destroy($id)
    {
        University::findOrFail($id)->delete();
        return back()->with('success', 'University removed from registry.');
    }

    /**
     * Send a synchronous email to all Student-role users about a new university.
     */
    private function notifyStudents(University $university): void
    {
        $students = User::where('role', 'Student')->get();

        Log::info("Attempting to notify " . $students->count() . " students about university: " . $university->name);

        foreach ($students as $student) {
            try {
                Mail::to($student->email)->send(
                    new NewUniversityAlert($university, $student->name)
                );
                Log::info("University Alert successfully sent to {$student->email}");
            } catch (\Exception $e) {
                Log::error("University Email Failed for {$student->email}: " . $e->getMessage());
            }
        }
    }
}
