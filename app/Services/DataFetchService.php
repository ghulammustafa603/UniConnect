<?php

namespace App\Services;

use App\Models\University;
use App\Models\Scholarship;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DataFetchService
{
    protected $programs = [
        'Computer Science', 'Data Science', 'Business Administration', 
        'Mechanical Engineering', 'International Relations', 
        'Public Health', 'Artificial Intelligence', 'Psychology',
        'Civil Engineering', 'Digital Marketing'
    ];

    protected $scholarshipTypes = [
        'Excellence Award', 'STEM Research Grant', 
        'Need-Based Financial Aid', 'International Alumni Scholarship',
        'Academic Merit Fellowship', 'Diversity & Inclusion Grant',
        'Post-Graduate Research Stipend', 'Undergraduate Entrance Award'
    ];

    protected $pakistanSpecificTypes = [
        'HEC Need-Based Scholarship', 'Provincial Endowment Fund (PEF)',
        'Vice Chancellor\'s Merit Award', 'Kamyab Jawan Grant',
        'Prime Minister\'s Laptop Scheme Eligible Scholarship',
        'Zakat & Ushr Department Bursary', 'Sindh Domicile Special Grant',
        'Punjab Educational Endowment Fund (PEEF)'
    ];

    /**
     * Syncs universities for a given country using the HipoLabs API.
     * Includes a self-healing retry mechanism (2 attempts).
     */
    public function syncUniversitiesByCountry($country)
    {
        $attempts = 0;
        $maxAttempts = 2;

        while ($attempts < $maxAttempts) {
            try {
                $response = Http::timeout(60)->get("http://universities.hipolabs.com/search?country=" . urlencode($country));
                
                if ($response->successful()) {
                    return $response->json();
                }

                $attempts++;
                Log::warning("API Attempt {$attempts} failed for {$country}. Retrying...");
                sleep(1);
            } catch (\Exception $e) {
                $attempts++;
                Log::error("API Exception on attempt {$attempts} for {$country}: " . $e->getMessage());
                if ($attempts < $maxAttempts) {
                    sleep(1);
                }
            }
        }

        return [];
    }

    /**
     * Processes a single university and generates related scholarships.
     */
    public function processUniversity($data)
    {
        $isPakistan = (Str::contains($data['country'], 'Pakistan') || Str::contains($data['name'], 'Pakistan'));

        // 1. Create/Update University (using updateOrCreate for safety)
        $university = University::updateOrCreate(
            ['name' => $data['name']],
            [
                'country' => $data['country'],
                'website' => $data['web_pages'][0] ?? 'N/A',
                'ranking' => rand(1, 1000),
                'programs' => collect($this->programs)->random(3)->implode(', '),
                'tuition_fee' => $isPakistan ? rand(500, 5000) : rand(5000, 60000)
            ]
        );

        // 2. High-Density Generation: 8-10 for Pakistan, 5 for others
        $count = $isPakistan ? rand(8, 10) : 5;
        
        // Distribution ratios: 50% Bachelor, 30% Master, 20% PhD
        for ($i = 0; $i < $count; $i++) {
            $rand = rand(1, 100);
            if ($rand <= 50) {
                $degreeLevel = 'Bachelor';
            } elseif ($rand <= 80) {
                $degreeLevel = 'Master';
            } else {
                $degreeLevel = 'PhD';
            }
            
            $this->generateScholarship($university, $isPakistan, $degreeLevel);
        }

        return $university;
    }

    /**
     * Helper to generate a realistic scholarship.
     */
    protected function generateScholarship(University $university, $isPakistan = false, $degreeLevel = 'Bachelor')
    {
        $type = $isPakistan ? collect($this->pakistanSpecificTypes)->random() : collect($this->scholarshipTypes)->random();
        $program = collect($this->programs)->random();
        
        // Localized Branded Naming based on Degree Level
        $degreePrefix = "";
        if ($degreeLevel === 'Bachelor') { $degreePrefix = "Undergraduate"; }
        elseif ($degreeLevel === 'Master') { $degreePrefix = "Graduate"; }
        else { $degreePrefix = "Post-Doctoral"; }

        $title = "{$degreePrefix} {$type} ({$university->name}) [{$degreeLevel}]";

        // Detailed criteria for precise Eligibility Checker matching
        if ($isPakistan) {
            $domiciles = ['Sindh Domicile', 'Punjab Domicile', 'Balochistan Residents', 'KP Residents'];
            $domicile = collect($domiciles)->random();
            $criteria = "Applicants must possess a valid $domicile and be pursuing a **$degreeLevel** degree. A minimum CGPA of 3.0 or 75% marks in Matric/FSc is required. " .
                        "This funding specifically targets students in the $program department. Candidates must be financially deserving under HEC guidelines.";
        } else {
            $criteria = "This global award is specifically for students pursuing a **$degreeLevel** program in $program. " .
                        "Applicants must have a minimum GPA of 3.5. Evidence of community leadership or research excellence is prioritized.";
        }

        Scholarship::updateOrCreate(
            [
                'university_id' => $university->university_id,
                'title' => $title
            ],
            [
                'amount' => $isPakistan ? rand(500, 10000) : rand(1000, 50000),
                'degree_level' => $degreeLevel,
                'eligibility_criteria' => $criteria,
                'deadline' => now()->addMonths(rand(1, 8))->format('Y-m-d'),
            ]
        );
    }
}
