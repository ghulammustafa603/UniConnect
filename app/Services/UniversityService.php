<?php

namespace App\Services;

use App\Models\University;
use App\Models\User;
use App\Mail\NewUniversityAlert;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UniversityService
{
    /**
     * Fetch university data from World Universities API and update local database.
     * Note: Depending on the specific API, URL and mapping may vary.
     * Assuming standard http://universities.hipolabs.com/search for demo purposes.
     */
    public function fetchAndStoreUniversities()
    {
        $response = Http::timeout(30)->get('http://universities.hipolabs.com/search');
        
        if ($response->failed()) {
            Log::error("Failed to fetch from Universities API: " . $response->status());
            return 0;
        }

        $data = $response->json();
        $count = 0;

        $newUniversities = [];
        foreach ($data as $index => $item) {
            // Limit to first 100 for demo speed
            if ($count >= 100) break;
            
            // Check if university already exists
            $exists = University::where('name', $item['name'])->exists();

            $university = University::updateOrCreate(
                ['name' => $item['name']],
                [
                    'country' => $item['country'],
                    'website' => isset($item['web_pages'][0]) ? $item['web_pages'][0] : 'N/A',
                    'ranking' => rand(1, 500), 
                    'programs' => 'Computer Science, Business Administration, Engineering',
                    'tuition_fee' => rand(5000, 30000)
                ]
            );

            if (!$exists) {
                $newUniversities[] = $university;
            }

            $count++;
        }

        // ── Notification: Alert on first few new universities to avoid timeout/spam ──
        if (!empty($newUniversities)) {
            $students = User::where('role', 'Student')->get();
            $alertLimit = 1; // Only notify for the first new one to demonstrate feature works

            foreach ($students as $student) {
                foreach (array_slice($newUniversities, 0, $alertLimit) as $newUni) {
                    try {
                        Mail::to($student->email)->send(
                            new NewUniversityAlert($newUni, $student->name)
                        );
                        Log::info("API Sync: Notification sent to {$student->email} for {$newUni->name}");
                    } catch (\Exception $e) {
                        Log::error("API Sync Notification Failed: " . $e->getMessage());
                    }
                }
            }
        }

        return $count;
    }
}
