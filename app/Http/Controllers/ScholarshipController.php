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

    public function eligibility(EligibilityChecker $checker)
    {
        $user = Auth::user();
        $scholarships = Scholarship::with('university')->get();
        $matches = [];

        foreach ($scholarships as $scholarship) {
            $result = $checker->evaluate($user, $scholarship);
            if ($result['score'] > 0) {
                $matches[] = [
                    'scholarship' => $scholarship,
                    'result' => $result
                ];
            }
        }

        // Sort by score descending
        usort($matches, function ($a, $b) {
            return $b['result']['score'] <=> $a['result']['score'];
        });

        return view('scholarships.eligibility', compact('matches', 'user'));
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
