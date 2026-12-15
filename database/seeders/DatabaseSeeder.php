<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadminabp@primacoal.co.id'],
            [
                'name' => 'Super Admin Artha Buana',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SUPER_ADMIN,
                'job_title' => 'Super Admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'adminabp@primacoal.co.id'],
            [
                'name' => 'Admin Operasional ABP',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'job_title' => 'Admin Operasional',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            WebsiteSettingSeeder::class,
            CompanyContentSeeder::class,
            ProjectSeeder::class,
            EditorialSeeder::class,
            CareerSeeder::class,
        ]);
    }
}
