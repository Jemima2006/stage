<?php

namespace Database\Seeders;

use App\Models\Classeroom;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClasseroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Classeroom::factory()->count(10)->create();
    }
}
