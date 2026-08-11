<?php

namespace Database\Factories;

use App\Models\Actualite;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Actualite>
 */
class ActualiteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'titleActu' => fake()->text(50),
            'linkActu' => fake()->url(),
            'dateActu' => fake()->date(),
            

        ];

    }
    
}
