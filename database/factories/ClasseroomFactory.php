<?php

namespace Database\Factories;

use App\Models\Classeroom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classeroom>
 */
class ClasseroomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'nom'=> fake()->randomElement([
            '3eme',
            '2nd',
            '1ere',
            'terminal',]),
            'code_classe'=> fake()->randomElement([
            'A',
            'B',
            'C',
            'D',
        ])
        ];
    }
}