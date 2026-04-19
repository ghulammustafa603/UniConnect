<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;

class RealUniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // =====================================
        // Pakistani Universities (20+)
        // =====================================
        $pakistaniUniversities = [
            ['name' => 'Sukkur IBA University', 'country' => 'Pakistan', 'ranking' => 300, 'programs' => 'Business, Computer Science, Engineering, Mathematics', 'website' => 'https://www.iba-suk.edu.pk'],
            ['name' => 'National University of Sciences and Technology (NUST)', 'country' => 'Pakistan', 'ranking' => 334, 'programs' => 'Engineering, IT, Medicine, Social Sciences', 'website' => 'https://nust.edu.pk'],
            ['name' => 'Quaid-e-Azam University', 'country' => 'Pakistan', 'ranking' => 315, 'programs' => 'Natural Sciences, Social Sciences, Biological Sciences', 'website' => 'https://qau.edu.pk'],
            ['name' => 'FAST NUCES', 'country' => 'Pakistan', 'ranking' => 800, 'programs' => 'Computer Science, Software Engineering, Business', 'website' => 'https://nu.edu.pk'],
            ['name' => 'IBA Karachi', 'country' => 'Pakistan', 'ranking' => 700, 'programs' => 'Business Administration, Computer Science, Economics', 'website' => 'https://www.iba.edu.pk'],
            ['name' => 'NED University of Engineering and Technology', 'country' => 'Pakistan', 'ranking' => 850, 'programs' => 'Civil, Mechanical, Electrical, Computing', 'website' => 'https://neduet.edu.pk'],
            ['name' => 'UET Lahore', 'country' => 'Pakistan', 'ranking' => 850, 'programs' => 'Engineering, Architecture, City & Regional Planning', 'website' => 'https://uet.edu.pk'],
            ['name' => 'Mehran University of Engineering & Technology', 'country' => 'Pakistan', 'ranking' => 900, 'programs' => 'Engineering, Technology, Architecture', 'website' => 'https://muet.edu.pk'],
            ['name' => 'GIKI', 'country' => 'Pakistan', 'ranking' => 900, 'programs' => 'Engineering Science, Computer Science, Management', 'website' => 'https://giki.edu.pk'],
            ['name' => 'University of the Punjab', 'country' => 'Pakistan', 'ranking' => 740, 'programs' => 'Arts, Sciences, Law, Information Technology', 'website' => 'https://pu.edu.pk'],
            ['name' => 'Dow University of Health Sciences', 'country' => 'Pakistan', 'ranking' => 800, 'programs' => 'Medicine, Dentistry, Pharmacy, Nursing', 'website' => 'https://duhs.edu.pk'],
            ['name' => 'SZABIST', 'country' => 'Pakistan', 'ranking' => 1000, 'programs' => 'Management, Computer Science, Media Sciences', 'website' => 'https://szabist.edu.pk'],
            ['name' => 'Bahria University', 'country' => 'Pakistan', 'ranking' => 950, 'programs' => 'Management, Engineering, Marine Sciences', 'website' => 'https://bahria.edu.pk'],
            ['name' => 'Air University', 'country' => 'Pakistan', 'ranking' => 950, 'programs' => 'Engineering, Computer Science, Aviation Management', 'website' => 'https://au.edu.pk'],
            ['name' => 'Peshawar University', 'country' => 'Pakistan', 'ranking' => 850, 'programs' => 'Social Sciences, Arts, Physical Sciences', 'website' => 'https://uop.edu.pk'],
            ['name' => 'COMSATS University Islamabad', 'country' => 'Pakistan', 'ranking' => 650, 'programs' => 'Computer Science, Physics, Mathematics, Management', 'website' => 'https://comsats.edu.pk'],
            ['name' => 'Lahore University of Management Sciences (LUMS)', 'country' => 'Pakistan', 'ranking' => 540, 'programs' => 'Business, Computer Science, Law, Humanities', 'website' => 'https://lums.edu.pk'],
            ['name' => 'Aga Khan University', 'country' => 'Pakistan', 'ranking' => 450, 'programs' => 'Medicine, Nursing, Education', 'website' => 'https://aku.edu'],
            ['name' => 'Bahauddin Zakariya University', 'country' => 'Pakistan', 'ranking' => 950, 'programs' => 'Agriculture, Engineering, Social Sciences', 'website' => 'https://bzu.edu.pk'],
            ['name' => 'Islamia University of Bahawalpur', 'country' => 'Pakistan', 'ranking' => 1000, 'programs' => 'Arts, Management, Computer Science, Agriculture', 'website' => 'https://iub.edu.pk'],
            ['name' => 'University of Karachi', 'country' => 'Pakistan', 'ranking' => 800, 'programs' => 'Sciences, Pharmacy, Management, Humanities', 'website' => 'https://uok.edu.pk'],
            ['name' => 'Sindh Agriculture University', 'country' => 'Pakistan', 'ranking' => 1200, 'programs' => 'Agriculture, Veterinary Sciences, IT', 'website' => 'https://sau.edu.pk'],
            ['name' => 'University of Engineering and Technology, Peshawar', 'country' => 'Pakistan', 'ranking' => 950, 'programs' => 'Engineering, Technology', 'website' => 'https://uetpeshawar.edu.pk'],
            ['name' => 'Liaquat University of Medical and Health Sciences', 'country' => 'Pakistan', 'ranking' => 1100, 'programs' => 'Medicine, Dentistry, Nursing', 'website' => 'https://lumhs.edu.pk'],
            ['name' => 'Sir Syed University of Engineering and Technology', 'country' => 'Pakistan', 'ranking' => 1300, 'programs' => 'Engineering, Computer Science, Bioinformatics', 'website' => 'https://ssuet.edu.pk']
        ];

        // =====================================
        // International Universities (30+)
        // =====================================
        $internationalUniversities = [
            ['name' => 'Massachusetts Institute of Technology (MIT)', 'country' => 'USA', 'ranking' => 1, 'programs' => 'Engineering, Computer Science, Physical Sciences', 'website' => 'https://mit.edu'],
            ['name' => 'Stanford University', 'country' => 'USA', 'ranking' => 2, 'programs' => 'Computer Science, Business, Engineering, Law', 'website' => 'https://stanford.edu'],
            ['name' => 'Harvard University', 'country' => 'USA', 'ranking' => 4, 'programs' => 'Law, Medicine, Business, Humanities', 'website' => 'https://harvard.edu'],
            ['name' => 'California Institute of Technology (Caltech)', 'country' => 'USA', 'ranking' => 6, 'programs' => 'Sciences, Engineering', 'website' => 'https://caltech.edu'],
            ['name' => 'University of Chicago', 'country' => 'USA', 'ranking' => 11, 'programs' => 'Economics, Social Sciences, Physical Sciences', 'website' => 'https://uchicago.edu'],
            ['name' => 'University of Oxford', 'country' => 'UK', 'ranking' => 3, 'programs' => 'Humanities, Medicine, Sciences, Social Sciences', 'website' => 'https://ox.ac.uk'],
            ['name' => 'University of Cambridge', 'country' => 'UK', 'ranking' => 2, 'programs' => 'Engineering, Sciences, Arts, Humanities', 'website' => 'https://cam.ac.uk'],
            ['name' => 'Imperial College London', 'country' => 'UK', 'ranking' => 6, 'programs' => 'Science, Engineering, Medicine, Business', 'website' => 'https://imperial.ac.uk'],
            ['name' => 'UCL (University College London)', 'country' => 'UK', 'ranking' => 9, 'programs' => 'Architecture, Medicine, Arts, Humanities', 'website' => 'https://ucl.ac.uk'],
            ['name' => 'University of Edinburgh', 'country' => 'UK', 'ranking' => 22, 'programs' => 'Arts, Humanities, Science, Medicine', 'website' => 'https://ed.ac.uk'],
            ['name' => 'University of Toronto', 'country' => 'Canada', 'ranking' => 21, 'programs' => 'Medicine, Engineering, Arts, Business', 'website' => 'https://utoronto.ca'],
            ['name' => 'McGill University', 'country' => 'Canada', 'ranking' => 30, 'programs' => 'Medicine, Science, Arts, Engineering', 'website' => 'https://mcgill.ca'],
            ['name' => 'University of British Columbia', 'country' => 'Canada', 'ranking' => 34, 'programs' => 'Science, Forestry, Arts, Engineering', 'website' => 'https://ubc.ca'],
            ['name' => 'University of Melbourne', 'country' => 'Australia', 'ranking' => 14, 'programs' => 'Law, Medicine, Education, Engineering', 'website' => 'https://unimelb.edu.au'],
            ['name' => 'University of Sydney', 'country' => 'Australia', 'ranking' => 19, 'programs' => 'Arts, Engineering, Medicine, Law', 'website' => 'https://sydney.edu.au'],
            ['name' => 'Australian National University', 'country' => 'Australia', 'ranking' => 30, 'programs' => 'Social Sciences, Physical Sciences, Arts', 'website' => 'https://anu.edu.au'],
            ['name' => 'Technical University of Munich (TUM)', 'country' => 'Germany', 'ranking' => 37, 'programs' => 'Engineering, Sciences, Medicine, IT', 'website' => 'https://tum.de'],
            ['name' => 'Heidelberg University', 'country' => 'Germany', 'ranking' => 55, 'programs' => 'Medicine, Life Sciences, Humanities', 'website' => 'https://uni-heidelberg.de'],
            ['name' => 'LMU Munich', 'country' => 'Germany', 'ranking' => 63, 'programs' => 'Arts, Sciences, Medicine, Humanities', 'website' => 'https://lmu.de'],
            ['name' => 'Tsinghua University', 'country' => 'China', 'ranking' => 25, 'programs' => 'Engineering, Computer Science, Architecture', 'website' => 'https://tsinghua.edu.cn'],
            ['name' => 'Peking University', 'country' => 'China', 'ranking' => 17, 'programs' => 'Arts, Sciences, Social Sciences, Medicine', 'website' => 'https://pku.edu.cn'],
            ['name' => 'National University of Singapore (NUS)', 'country' => 'Singapore', 'ranking' => 8, 'programs' => 'Business, Engineering, Computing, Medicine', 'website' => 'https://nus.edu.sg'],
            ['name' => 'Nanyang Technological University (NTU)', 'country' => 'Singapore', 'ranking' => 26, 'programs' => 'Engineering, Business, Sciences', 'website' => 'https://ntu.edu.sg'],
            ['name' => 'University of Tokyo', 'country' => 'Japan', 'ranking' => 28, 'programs' => 'Engineering, Medicine, Science, Economics', 'website' => 'https://u-tokyo.ac.jp'],
            ['name' => 'Kyoto University', 'country' => 'Japan', 'ranking' => 46, 'programs' => 'Science, Engineering, Medicine', 'website' => 'https://kyoto-u.ac.jp'],
            ['name' => 'Seoul National University', 'country' => 'South Korea', 'ranking' => 41, 'programs' => 'Engineering, Medicine, Natural Sciences', 'website' => 'https://snu.ac.kr'],
            ['name' => 'KAIST', 'country' => 'South Korea', 'ranking' => 56, 'programs' => 'Science, Technology, Engineering', 'website' => 'https://kaist.ac.kr'],
            ['name' => 'Sorbonne University', 'country' => 'France', 'ranking' => 59, 'programs' => 'Science, Medicine, Humanities', 'website' => 'https://sorbonne-universite.fr'],
            ['name' => 'ETH Zurich', 'country' => 'Switzerland', 'ranking' => 7, 'programs' => 'Science, Technology, Engineering, Mathematics', 'website' => 'https://ethz.ch'],
            ['name' => 'EPFL', 'country' => 'Switzerland', 'ranking' => 36, 'programs' => 'Engineering, Science', 'website' => 'https://epfl.ch'],
            ['name' => 'Delft University of Technology', 'country' => 'Netherlands', 'ranking' => 47, 'programs' => 'Architecture, Engineering, IT', 'website' => 'https://tudelft.nl'],
            ['name' => 'University of Copenhagen', 'country' => 'Denmark', 'ranking' => 107, 'programs' => 'Health Sciences, Humanities, Science', 'website' => 'https://ku.dk']
        ];

        // Combine both data streams
        $allUniversities = array_merge($pakistaniUniversities, $internationalUniversities);

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($allUniversities as $data) {
            // firstOrCreate securely creates them if they do not exist
            // If they already exist (match by name), it is completely ignored and untouched!
            $university = University::firstOrCreate(
                ['name' => $data['name']],
                $data
            );

            if ($university->wasRecentlyCreated) {
                $createdCount++;
            } else {
                $updatedCount++; // It just indicates it was skipped/untouched
            }
        }

        $this->command->info("Universities appended successfully!");
        $this->command->info("Brand new records correctly added: {$createdCount}");
        $this->command->info("Existing records safely ignored: {$updatedCount}");
    }
}
