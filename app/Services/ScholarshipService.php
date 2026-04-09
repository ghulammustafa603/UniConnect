<?php

namespace App\Services;

use App\Models\User;
use App\Models\Scholarship;
use App\Models\University;
use App\Mail\NewScholarshipAlert;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ScholarshipService
{
    /**
     * Sycronizes global scholarship data into the local database.
     * Maps scholarships to existing universities to maintain relational integrity.
     */
    public function syncScholarships()
    {
        // Sample high-quality global scholarship data collection
        $scholarshipFeed = [
            [
                'title' => 'Global Excellence Fellowship',
                'amount' => 15000,
                'eligibility_criteria' => 'Academic excellence in STEM fields. Open to international students.',
                'deadline' => '2026-12-01',
                'preferred_universities' => ['Harvard University', 'Oxford University', 'Stanford University']
            ],
            [
                'title' => 'Emerging Leaders Grant',
                'amount' => 8000,
                'eligibility_criteria' => 'Demonstrated leadership in community service. 3.0+ GPA required.',
                'deadline' => '2026-10-15',
                'preferred_universities' => ['University of Toronto', 'MCGill University', 'University of Melbourne']
            ],
            [
                'title' => 'Women in Tech Scholarship',
                'amount' => 12000,
                'eligibility_criteria' => 'Female students pursuing Computer Science or Engineering degrees.',
                'deadline' => '2026-09-30',
                'preferred_universities' => ['MIT', 'ETH Zurich', 'National University of Singapore']
            ],
            [
                'title' => 'Sustainable Future Award',
                'amount' => 5000,
                'eligibility_criteria' => 'Project proposal focusing on environmental sustainability.',
                'deadline' => '2026-11-20',
                'preferred_universities' => ['University of British Columbia', 'University of Edinburgh']
            ],
            [
                'title' => 'Social Impact Fellowship',
                'amount' => 10000,
                'eligibility_criteria' => 'Students from developing countries with a focus on social entrepreneurship.',
                'deadline' => '2026-08-15',
                'preferred_universities' => ['London School of Economics', 'Sciences Po']
            ]
        ];

        $syncCount = 0;

        $newScholarships = [];
        foreach ($scholarshipFeed as $item) {
            // Find a matching university
            $university = University::where(function($query) use ($item) {
                foreach ($item['preferred_universities'] as $name) {
                    $query->orWhere('name', 'like', '%' . $name . '%');
                }
            })->first() ?: University::first();

            if (!$university) continue;

            // Check if already exists
            $exists = Scholarship::where('title', $item['title'])
                ->where('university_id', $university->university_id)
                ->exists();

            $scholarship = Scholarship::updateOrCreate(
                ['title' => $item['title'], 'university_id' => $university->university_id],
                [
                    'amount' => $item['amount'],
                    'eligibility_criteria' => $item['eligibility_criteria'],
                    'deadline' => $item['deadline'],
                ]
            );

            if (!$exists) {
                $newScholarships[] = $scholarship->load('university');
            }

            $syncCount++;
        }

        // ── Notification Logic ──
        if (!empty($newScholarships)) {
            $students = User::where('role', 'Student')->get();
            $alertLimit = 1; // Limit for demo

            foreach ($students as $student) {
                foreach (array_slice($newScholarships, 0, $alertLimit) as $newSch) {
                    try {
                        Mail::to($student->email)->send(
                            new NewScholarshipAlert($newSch, $student->name)
                        );
                        Log::info("Scholarship Sync: Notification sent to {$student->email}");
                    } catch (\Exception $e) {
                        Log::error("Scholarship Sync Email Failed: " . $e->getMessage());
                    }
                }
            }
        }

        return $syncCount;
    }
}
