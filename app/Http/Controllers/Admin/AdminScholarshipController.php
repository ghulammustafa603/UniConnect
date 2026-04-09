<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\University;
use App\Models\User;
use App\Mail\NewScholarshipAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

use App\Services\ScholarshipService;

class AdminScholarshipController extends Controller
{
    protected $scholarshipService;

    public function __construct(ScholarshipService $scholarshipService)
    {
        $this->scholarshipService = $scholarshipService;
    }

    public function sync()
    {
        // Triggers the automated global sync.
        $count = $this->scholarshipService->syncScholarships();
        return back()->with('success', "Successfully synchronized {$count} global scholarship programs into the system.");
    }

    public function index()
    {
        $scholarships = Scholarship::with('university')->paginate(20);
        $universities = University::all(['university_id', 'name']); // For the create dropdown
        
        return view('admin.scholarships.index', compact('scholarships', 'universities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'university_id' => 'required|exists:universities,university_id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'eligibility_criteria' => 'required|string',
            'deadline' => 'required|date',
        ]);

        $scholarship = Scholarship::create($data);

        // Load the university relationship for the email template
        $scholarship->load('university');

        // ── Synchronous Email: Alert all Students ──
        $this->notifyStudents($scholarship);

        return back()->with('success', 'New Scholarship program initiated. Email alerts sent to all students!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'university_id' => 'required|exists:universities,university_id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'eligibility_criteria' => 'required|string',
            'deadline' => 'required|date',
        ]);

        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update($data);

        return back()->with('success', 'Scholarship terms successfully refined.');
    }

    public function destroy($id)
    {
        Scholarship::findOrFail($id)->delete();
        return back()->with('success', 'Scholarship revoked and removed.');
    }

    /**
     * Send a synchronous email to all Student-role users about a new scholarship.
     * Designed for small demo datasets — no queue needed.
     */
    private function notifyStudents(Scholarship $scholarship): void
    {
        $students = User::where('role', 'Student')->get();

        foreach ($students as $student) {
            try {
                Mail::to($student->email)->send(
                    new NewScholarshipAlert($scholarship, $student->name)
                );
            } catch (\Exception $e) {
                Log::error("Scholarship Email Failed for {$student->email}: " . $e->getMessage());
            }
        }
    }
}
