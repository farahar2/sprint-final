<?php

namespace Database\Seeders;

use App\Models\Blueprint; // ← Cette ligne doit être là
use App\Models\User;      // ← Celle-là aussi
use Illuminate\Database\Seeder;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@threadforge.com'],
            [
                'name'     => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        Blueprint::factory()
            ->count(5)
            ->create(['user_id' => $user->id]);
    }
}