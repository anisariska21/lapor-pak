<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $admin = User::updateOrCreate([
            'name' => 'Admin Lapor Pak',
            'email' => 'admin@laporpak.com',
            'password' => bcrypt('password')
         ]);
          $admin->assignRole('admin');
    }
}
