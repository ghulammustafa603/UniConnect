<?php

namespace App\Services;

use App\Models\User;
use App\Models\Scholarship;
use Illuminate\Support\Str;

class EligibilityChecker
{
    /**
     * Evaluates the user's profile against the scholarship's eligibility criteria.
     * Returns an array mapping of fit score, status, and rationale.
     */
    public function evaluate(User $user, Scholarship $scholarship)
    {
        $score = 0;
        $reasons = [];

        // -------------------------------------------------------------
        // Step 1: University Match
        // -------------------------------------------------------------
        $universityMatch = false;
        
        // HEC generates a bypass (assuming university name maps directly)
        $isGlobalHec = ($scholarship->university && stripos($scholarship->university->name, 'Higher Education Commission') !== false) || 
                       ($scholarship->university && stripos($scholarship->university->name, 'HEC') !== false);

        if ($isGlobalHec) {
            $universityMatch = true;
            $reasons[] = "✅ University Match: Bypassed - This is a national HEC grant open to all.";
        } elseif (!empty($user->university_id) && $user->university_id == $scholarship->university_id) {
            $universityMatch = true;
            $reasons[] = "✅ University Match: You securely belong to the correct institution.";
        } else {
            $reasons[] = "❌ University Mismatch: This award is exclusive to another university.";
        }

        // -------------------------------------------------------------
        // Step 2: Department Match
        // -------------------------------------------------------------
        $departmentMatch = false;
        
        // Allow fallback to program_interest if department is not defined in User 
        $userDept = $user->department ?? $user->program_interest ?? '';
        $scholarshipDept = $scholarship->department ?? $scholarship->eligibility_criteria ?? '';

        if (empty(trim($scholarshipDept)) || strtolower(trim($scholarshipDept)) === 'all') {
            $departmentMatch = true;
            $reasons[] = "✅ Department Match: Bypassed - Open to All departments.";
        } elseif (!empty($userDept) && stripos(trim($userDept), trim($scholarshipDept)) !== false) {
            // Using stripos ensures "Computer Science" matches "Computer Science & IT"
            $departmentMatch = true;
            $reasons[] = "✅ Department Match: Your department correctly aligns with this award.";
        } else {
            $reasons[] = "❌ Department Mismatch: This award requires the {$scholarshipDept} department.";
        }

        // -------------------------------------------------------------
        // Result: Strict Two-Step Gate
        // -------------------------------------------------------------
        if ($universityMatch && $departmentMatch) {
            $status = 'Eligible';
            $score = 100;
        } else {
            $status = 'Not Eligible';
            $score = 0;
        }

        return [
            'score'    => $score,
            'status'   => $status,
            'reasons'  => $reasons,
        ];
    }
}
