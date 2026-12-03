<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ExerciseSeeder::class);

        // Akun demo (bukan password pribadi): demo@fitlog.test / password
        User::firstOrCreate(
            ['email' => 'demo@fitlog.test'],
            ['name' => 'Demo FitLog', 'password' => 'password']
        );
    }
}
