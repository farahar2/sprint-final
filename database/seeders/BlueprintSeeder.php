<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        // Crée un user de test si aucun n'existe
        $user = User::firstOrCreate(
            ['email' => 'test@threadforge.com'],
            [
                'name'     => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        // Crée 5 blueprints pour ce user
        Blueprint::factory()
            ->count(5)
            ->create(['user_id' => $user->id]);
    }
}