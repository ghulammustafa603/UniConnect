<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Services\EligibilityChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholarship::with('university');

        // Typo-Tolerant, Fuzzy Search Logic
        if ($request->filled('search')) {
            $search = $request->search;
            $wildcardSearch = '%' . str_replace(' ', '%', $search) . '%';
            
            $query->where(function($q) use ($search, $wildcardSearch) {
                $q->where('title', 'like', $wildcardSearch)
                  ->orWhereRaw('SOUNDEX(title) = SOUNDEX(?)', [$search]);
            });
        }

        // New Dropdown Logic: Fetch distinct countries via University model
        $countries = \App\Models\University::distinct()->orderBy('country')->pluck('country');

        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', $request->amount_min);
        }

        if ($request->filled('country')) {
            $query->whereHas('university', function($q) use ($request) {
                // Precise exact matching for the dropdown value
                $q->where('country', $request->country);
            });
        }

        if ($request->filled('degree_level')) {
            $query->where('degree_level', $request->degree_level);
        }

        if ($request->filled('deadline_before')) {
            $query->where('deadline', '<=', $request->deadline_before);
        }

        $scholarships = $query->paginate(15);

        return view('scholarships.index', compact('scholarships', 'countries'));
    }

    public function eligibility(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        // 1. Query & Evaluate Scholarships
        $scholarshipQuery = Scholarship::with('university');
        if ($search) {
            $scholarshipQuery->where('title', 'like', '%' . $search . '%');
        }
        
        $scholarships = $scholarshipQuery->get()->map(function ($scholarship) use ($user) {
            $report = ['status' => true, 'reasons' => []];

            // Gate 1: Institution
            $isGlobalHec = ($scholarship->university && stripos($scholarship->university->name, 'HEC') !== false) || 
                           ($scholarship->university && stripos($scholarship->university->name, 'Higher Education Commission') !== false);
            
            if (!$isGlobalHec && $scholarship->university_id != null && $scholarship->university_id != $user->university_id) {
                $report['status'] = false;
                $uniName = $scholarship->university->name ?? 'another university';
                $report['reasons'][] = "This grant is exclusive to students of {$uniName}.";
            }

            // Gate 2: Department
            $userDept = $user->department ?? $user->program_interest ?? '';
            $scholarDept = $scholarship->department ?? $scholarship->eligibility_criteria ?? '';
            
            if (!empty(trim($scholarDept)) && strtolower(trim($scholarDept)) !== 'all') {
                // If user dept is empty OR neither string maps within the other
                if (empty($userDept) || (stripos(trim($userDept), trim($scholarDept)) === false && stripos(trim($scholarDept), trim($userDept)) === false)) {
                    $report['status'] = false;
                    $report['reasons'][] = "Requires enrollment in the {$scholarDept} department.";
                }
            }

            // Gate 3: CGPA (safely bypassed if null on the scholarship table)
            if (!empty($scholarship->min_cgpa)) {
                if ($user->cgpa === null) {
                    $report['status'] = false;
                    $report['reasons'][] = "Please update your CGPA in your profile to check eligibility.";
                } elseif ($user->cgpa < $scholarship->min_cgpa) {
                    $report['status'] = false;
                    $report['reasons'][] = "Requires a minimum CGPA of {$scholarship->min_cgpa}.";
                }
            }

            // Gate 4: Income (safely bypassed if null on the scholarship table)
            if (!empty($scholarship->max_income)) {
                if ($user->family_income === null) {
                    $report['status'] = false;
                    $report['reasons'][] = "Please update your Family Income in your profile to check eligibility.";
                } elseif ($user->family_income > $scholarship->max_income) {
                    $report['status'] = false;
                    $report['reasons'][] = "Requires a maximum family income of Rs. {$scholarship->max_income}.";
                }
            }

            $scholarship->eligibility_report = $report;
            // Optional: Maintain `is_eligible` flat mapped boolean so universities layout doesn't crash if shared
            $scholarship->is_eligible = $report['status'];

            return $scholarship;
        });

        // 2. Query & Evaluate Universities
        $uniQuery = \App\Models\University::query();
        if ($search) {
            $uniQuery->where('name', 'like', '%' . $search . '%');
        }
        
        $universities = $uniQuery->get()->map(function ($uni) use ($user) {
            $userDept = $user->department ?? $user->program_interest ?? '';
            $uni->is_eligible = false;
            
            if (!empty($userDept) && !empty($uni->programs) && stripos($uni->programs, trim($userDept)) !== false) {
                $uni->is_eligible = true;
            }
            return $uni;
        });

        return view('scholarships.eligibility', compact('scholarships', 'universities', 'user', 'search'));
    }

    public function show($id, EligibilityChecker $checker)
    {
        $scholarship = Scholarship::with('university')->findOrFail($id);
        $user = Auth::user();

        // Run the engine
        $eligibility = null;
        if ($user) {
            $eligibility = $checker->evaluate($user, $scholarship);
        }

        return view('scholarships.show', compact('scholarship', 'eligibility'));
    }
}
