<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classroom>
 */
class ClassroomFactory extends Factory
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
