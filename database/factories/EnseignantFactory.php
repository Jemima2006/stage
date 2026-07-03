<?php

namespace Database\Factories;

use App\Models\Enseignant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enseignant>
 */
class EnseignantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                'nom' => fake()->lastName(),
                'prenom' => fake()->firstName(),
                'matiere' =>  fake()->randomElement(['Mathématiques','Français','Physique','SVT',       'Hist-GEO','Anglais','Informatique',]),
                'email' => fake()->unique()->safeEmail(),
                'telephone' => fake()->phoneNumber(),
                'classroom_id' => fake()->numberBetween(1, 50),   
        ];
    }
}
