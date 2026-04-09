<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $existingAdmin = User::where('email', 'ghulammustafa.bscsf22@iba-suk.edu.pk')->first();
        
        if (!$existingAdmin) {
            User::create([
                'name' => 'Ghulam Mustafa',
                'email' => 'ghulammustafa.bscsf22@iba-suk.edu.pk',
                'password_hash' => Hash::make('Ghulam786@12'),
                'role' => 'Admin',
                'country' => 'Pakistan',
                'program_interest' => 'Computer Science',
                'bio' => 'System Administrator for UniConnect.'
            ]);
        }
    }
}
