<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BlueprintFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'          => 1,
            'name'             => $this->faker->words(3, true),
            'tone_description' => $this->faker->sentence(10),
            // ex: "Ton professionnel, direct, sans emoji"
            'max_characters'   => $this->faker->randomElement([
                                    280,
                                    500,
                                    1000,
                                    2000
                                  ]),
            'max_hashtags'     => $this->faker->numberBetween(0, 5),
            'regle_supp'       => $this->faker->sentence(8),
            // ex: "Ne pas mentionner la concurrence"
        ];
    }
}