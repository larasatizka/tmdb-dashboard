<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie; 

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Movie::create([
            'api_id' => 1,
            'title' => 'Sample Movie',
            'release_date' => now(),
            'genre' => 'Action',
            'rating' => 8.5
        ]);
    }
}
