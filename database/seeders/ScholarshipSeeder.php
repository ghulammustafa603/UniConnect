<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Scholarship;
use App\Models\University;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ScholarshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define realistic dummy data pools
        $prefixes = ['HEC Indigenous', 'Fulbright', 'DAAD', 'Sindh Endowment', 'Commonwealth', 'Chevening', 'Erasmus+', 'MEXT', 'Aga Khan', 'Gates Cambridge', 'Knight-Hennessy', 'Rhodes', 'Endeavour'];
        $suffixes = ['Scholarship', 'Fellowship', 'Grant', 'Fund', 'Award', 'Program', 'Endowment'];
        $fields = ['Engineering', 'Medical', 'IT & Computer Science', 'Business & Management', 'Arts & Humanities', 'Social Sciences', 'Natural Sciences'];
        $countries = ['Pakistan', 'USA', 'Germany', 'UK', 'Australia', 'Japan', 'Canada', 'France', 'China', 'South Korea'];
        $degreeLevels = ['Bachelor', 'Master', 'PhD'];

        // Ensure we have some universities to attach scholarships to
        $universityIds = [];
        foreach ($countries as $country) {
            $university = University::firstOrCreate(
                ['name' => "Global Excellence University {$country}"],
                [
                    'country' => $country,
                    'ranking' => rand(100, 500),
                    'programs' => 'Various Undergraduate and Graduate Programs',
                    'tuition_fee' => 0.00,
                    'website' => "https://example.com/univ-{$country}"
                ]
            );
            $universityIds[] = $university->university_id;
        }

        $scholarships = [];

        for ($i = 0; $i < 500; $i++) {
            // Generate a realistic title
            $title = $prefixes[array_rand($prefixes)] . ' ' . $fields[array_rand($fields)] . ' ' . $suffixes[array_rand($suffixes)];
            
            // Randomly assign fields
            $degreeLevel = $degreeLevels[array_rand($degreeLevels)];
            $amount = rand(500, 50000); // Random amount between 500 and 50,000
            
            // Random deadline between 1 week and 1 year in the future
            $daysInFuture = rand(7, 365);
            $deadline = Carbon::now()->addDays($daysInFuture)->format('Y-m-d');
            
            // Randomly assign GPAs into eligibility criteria
            $minGpa = number_format((rand(25, 40) / 10), 1); // Generates 2.5 to 4.0
            $eligibility = "Applicants must have a minimum GPA of {$minGpa} and demonstrate excellence in their prior academic records.";

            // Random university
            $universityId = $universityIds[array_rand($universityIds)];

            $scholarships[] = [
                'university_id' => $universityId,
                'title' => $title,
                'amount' => $amount,
                'degree_level' => $degreeLevel,
                'eligibility_criteria' => $eligibility,
                'deadline' => $deadline,
                'source' => 'seeder',
                'created_at' => Carbon::now(),
            ];
            
            // Chunk inserts into smaller batches of 100 to avoid memory limit issues
            if (count($scholarships) >= 100) {
                Scholarship::insert($scholarships);
                $scholarships = []; // Reset the array
            }
        }

        // Insert remaining scholarships
        if (count($scholarships) > 0) {
            Scholarship::insert($scholarships);
        }

        $this->command->info('Generated 500 realistic dummy scholarships successfully.');
    }
}
