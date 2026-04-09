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
        $criteria = strtolower($scholarship->eligibility_criteria);

        // Evaluate Country
        if (!empty($user->country)) {
            if (Str::contains($criteria, strtolower($user->country))) {
                $score += 50;
                $reasons[] = "✅ Your country ({$user->country}) is explicitly mentioned in the criteria.";
            } else {
                $reasons[] = "❌ Your country ({$user->country}) was not found in the criteria text.";
            }
        } else {
            $reasons[] = "⚠️ Your profile is missing a country setting.";
        }

        // Evaluate Program Interest
        if (!empty($user->program_interest)) {
            if (Str::contains($criteria, strtolower($user->program_interest))) {
                $score += 30; // Weighted lower than degree level
                $reasons[] = "✅ Your requested program ({$user->program_interest}) matched the scholarship targets.";
            } else {
                $reasons[] = "❌ Your program ({$user->program_interest}) was not found in the criteria text.";
            }
        }

        // Evaluate Degree Level matching (STRICT)
        if (!empty($user->degree_level)) {
            if ($user->degree_level === $scholarship->degree_level) {
                $score += 40; // Critical matching component
                $reasons[] = "✅ Highly Eligible: Your degree objective ({$user->degree_level}) perfectly matches this award.";
            } else {
                $reasons[] = "❌ Degree Mismatch: This is a {$scholarship->degree_level} level award.";
            }
        }

        // Determine Status
        if ($score >= 100) {
            $status = 'Highly Eligible';
        } elseif ($score >= 70) {
            $status = 'Eligible';
        } elseif ($score >= 40) {
            $status = 'Partially Eligible';
        } else {
            $status = 'Not Eligible';
        }

        return [
            'score'    => $score,
            'status'   => $status,
            'reasons'  => $reasons,
        ];
    }
}
