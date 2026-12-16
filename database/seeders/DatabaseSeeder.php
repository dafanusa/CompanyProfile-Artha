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
            ['email' => 'Superadmin@primacoal.com'],
            [
                'name' => 'Super Admin Artha Buana',
                'password' => Hash::make('SuperadminArtha2026@'),
                'role' => User::ROLE_SUPER_ADMIN,
                'job_title' => 'Super Admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'Admin@primacoal.com'],
            [
                'name' => 'Admin Operasional ABP',
                'password' => Hash::make('Adminarthabuana@2026'),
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
