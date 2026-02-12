<?php
// database/seeders/DemoDataSeeder.php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        // Create demo user
        User::create([
            'name' => 'Demo User',
            'email' => 'demo@ev.com',
            'password' => Hash::make('demo123'),
        ]);

        // Add more demo data as needed
    }
}
