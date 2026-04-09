<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DataFetchService;
use Illuminate\Support\Facades\DB;

class FetchGlobalData extends Command
{
    /**
     * The name and signature of the console command.
     * @var string
     */
    protected $signature = 'uniconnect:fetch-global-data';

    /**
     * The console command description.
     * @var string
     */
    protected $description = 'Massively populate the database with global university and scholarship data for testing.';

    protected $dataService;

    /**
     * Create a new command instance.
     */
    public function __construct(DataFetchService $dataService)
    {
        parent::__construct();
        $this->dataService = $dataService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Now expanded to include China, Malaysia, Germany, and Turkey
        $countries = [
            'United States', 'United Kingdom', 'Canada', 'Australia', 
            'Pakistan', 'Islamic Republic of Pakistan', 
            'Turkey', 'Germany', 'Malaysia', 'China'
        ];
        
        $this->info("🚀 Starting Deep Global Data Fetch (UniConnect Phase 10)...");
        $this->warn("Note: This script now targets 10 countries with high-density scholarship generation.");

        foreach ($countries as $country) {
            $this->info("\n🌍 Fetching Universities for {$country}...");
            
            $universities = $this->dataService->syncUniversitiesByCountry($country);
            $total = count($universities);

            if ($total === 0) {
                $this->error("❌ No data received for {$country}. Skipping...");
                continue;
            }

            $this->info("🔍 Found {$total} institutions. Beginning registry synchronization...");

            $bar = $this->output->createProgressBar($total);
            $bar->start();

            // Process each university individually to manage memory and provide granular feedback
            foreach ($universities as $item) {
                // Use a database transaction to ensure atomicity for each entry
                DB::transaction(function() use ($item) {
                    $this->dataService->processUniversity($item);
                });

                $bar->advance();
            }

            $bar->finish();
            $this->info("\n✅ Completed {$country}. Registry is live.");
            
            // Clear internal memory after each country to prevent leakage
            unset($universities);
            gc_collect_cycles();
        }

        $this->info("\n🎯 Global Data Synchronization Successful! UniConnect database is fully populated.");
        return 0;
    }
}
