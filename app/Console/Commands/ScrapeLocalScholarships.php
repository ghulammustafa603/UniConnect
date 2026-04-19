<?php

namespace App\Console\Commands;

use App\Models\Scholarship;
use App\Models\University;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;

class ScrapeLocalScholarships extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'uniconnect:scrape-local';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape scholarships from multiple international platforms';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // ==========================================
        // Configuration Array for Multiple Sources
        // ==========================================
        $scrapingSources = [
            [
                'name'              => 'HEC Scraper',
                'url'               => 'https://example.com/hec-scholarships', // Placeholder for Pakistan HEC
                'country_tag'       => 'Pakistan',
                'wrapper_selector'  => '.scholarship-card',
                'title_selector'    => '.scholarship-title',
                'degree_selector'   => '.scholarship-degree',
                'deadline_selector' => '.scholarship-deadline',
            ],
            [
                'name'              => 'DAAD Scraper',
                'url'               => 'https://example.com/daad-scholarships', // Placeholder for German DAAD
                'country_tag'       => 'Germany',
                'wrapper_selector'  => '.result-item',
                'title_selector'    => 'h3.title',
                'degree_selector'   => '.course-type',
                'deadline_selector' => '.application-deadline',
            ],
            [
                'name'              => 'British Council Scraper',
                'url'               => 'https://example.com/british-council', // Placeholder for UK
                'country_tag'       => 'UK',
                'wrapper_selector'  => '.list-item',
                'title_selector'    => '.field-title',
                'degree_selector'   => '.field-study-level',
                'deadline_selector' => '.field-date',
            ],
            [
                'name'              => 'Fulbright Scraper',
                'url'               => 'https://example.com/fulbright', // Placeholder for USA
                'country_tag'       => 'USA',
                'wrapper_selector'  => '.grant-item',
                'title_selector'    => '.grant-name',
                'degree_selector'   => '.grant-degree',
                'deadline_selector' => '.grant-deadline',
            ],
        ];

        $this->info("Starting Multi-Target Scraping Engine...");

        $totalScraped = 0;

        foreach ($scrapingSources as $source) {
            $this->newLine();
            $this->info("Fetching data from: {$source['name']} ({$source['url']})");

            try {
                // Using Laravel's Http client to fetch the HTML
                $response = Http::timeout(10)->get($source['url']);
                
                if (!$response->successful()) {
                    $this->error("Failed to scrape {$source['name']}: [HTTP {$response->status()}] URL unreachable.");
                    continue; // Skip to the next website
                }

                $html = $response->body();
                // Initialize the DOMCrawler
                $crawler = new Crawler($html);

                // Create or find a generalized university for this specific country
                $university = University::firstOrCreate(
                    ['name' => "Global Scholarships - {$source['country_tag']}"],
                    [
                        'country'     => $source['country_tag'],
                        'ranking'     => 999, // dummy value
                        'programs'    => 'Aggregated Programs',
                        'tuition_fee' => 0.00,
                        'website'     => $source['url']
                    ]
                );

                $sourceScrapedCount = 0;

                // Loop through the specific html wrapper for each scholarship item
                $crawler->filter($source['wrapper_selector'])->each(function (Crawler $node) use ($source, $university, &$sourceScrapedCount) {
                    try {
                        // Extract Title
                        $title = $node->filter($source['title_selector'])->count() > 0 
                            ? $node->filter($source['title_selector'])->text() 
                            : 'Unknown Title';

                        if ($title === 'Unknown Title') {
                            return; // Skip if no title
                        }

                        // Extract Degree Level (Fallback to Bachelor if not found)
                        $degreeLevelRaw = $node->filter($source['degree_selector'])->count() > 0 
                            ? $node->filter($source['degree_selector'])->text() 
                            : '';
                            
                        $degreeLevel = 'Bachelor'; // default minimal required degree level
                        if (stripos($degreeLevelRaw, 'Master') !== false) {
                            $degreeLevel = 'Master';
                        } elseif (stripos($degreeLevelRaw, 'PhD') !== false || stripos($degreeLevelRaw, 'Doctor') !== false) {
                            $degreeLevel = 'PhD';
                        }

                        // Extract Deadline
                        $deadlineRaw = $node->filter($source['deadline_selector'])->count() > 0 
                            ? $node->filter($source['deadline_selector'])->text() 
                            : date('Y-m-d');
                            
                        $deadline = date('Y-m-d', strtotime($deadlineRaw)); 
                        if (!$deadline || $deadline == '1970-01-01') {
                            $deadline = date('Y-m-d', strtotime('+30 days')); // fallback logic if invalid
                        }

                        // Hardcode default values for missing scraped data
                        $amount = 0.00;
                        $eligibility = "Detailed eligibility criteria available on {$source['name']}.";

                        // Insert or Update the scholarship
                        Scholarship::updateOrCreate(
                            [
                                'title'         => trim($title),
                                'university_id' => $university->university_id,
                            ],
                            [
                                'amount'               => $amount,
                                'degree_level'         => $degreeLevel,
                                'eligibility_criteria' => $eligibility,
                                'deadline'             => $deadline,
                                'source'               => $source['name'], // Source tagged here
                            ]
                        );

                        $sourceScrapedCount++;
                    } catch (\Exception $e) {
                        // Internal parsing block catch, to continue to next item if one fails
                        $this->warn("Skipped an item in {$source['name']} due to parsing error: " . $e->getMessage());
                    }
                });

                $this->info("Successfully extracted {$sourceScrapedCount} scholarships from {$source['name']}.");
                $totalScraped += $sourceScrapedCount;

            } catch (\Exception $e) {
                // Outer try-catch block for network failures/website layout overhauls
                $this->error("Failed to scrape {$source['name']}: [Error] " . $e->getMessage());
                // Command naturally continues to next item in $scrapingSources loop
            }
        }

        $this->newLine();
        $this->info("Scraping Engine Finished! Total new/updated records: {$totalScraped}");
    }
}
