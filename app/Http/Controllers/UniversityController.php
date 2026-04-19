<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Services\UniversityService;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    protected $universityService;

    public function __construct(UniversityService $universityService)
    {
        $this->universityService = $universityService;
    }

    public function index(Request $request)
    {
        $query = University::query();

        // Typo-Tolerant, Fuzzy Search Logic
        if ($request->filled('search')) {
            $search = $request->search;
            $wildcardSearch = '%' . str_replace(' ', '%', $search) . '%';
            
            $query->where(function($q) use ($search, $wildcardSearch) {
                $q->where('name', 'like', $wildcardSearch)
                  ->orWhereRaw('SOUNDEX(name) = SOUNDEX(?)', [$search]);
            });
        }

        // New Dropdown Logic: Fetch distinct countries for filtering
        $countries = University::distinct()->orderBy('country')->pluck('country');

        // Precise filtering based on dropdown selection
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('program')) {
            $query->where('programs', 'like', '%' . $request->program . '%');
        }

        if ($request->filled('ranking_max')) {
            $query->where('ranking', '<=', $request->ranking_max);
        }

        $universities = $query->paginate(15);

        return view('universities.index', compact('universities', 'countries'));
    }

    public function syncApi()
    {
        // Typically protected by Admin role, this triggers the background sync
        $count = $this->universityService->fetchAndStoreUniversities();
        return redirect()->back()->with('success', "Successfully synced {$count} universities from the World Universities API.");
    }
}
