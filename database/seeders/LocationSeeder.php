<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::create([
            'name' => 'Rak A1',
        ]);
        
        Location::create([
            'name' => 'Rak A2',
        ]);

        Location::create([
            'name' => 'Rak A3',
        ]);

        Location::create([
            'name' => 'Rak B1',
        ]);

        Location::create([
            'name' => 'Rak B2',
        ]);

        Location::create([
            'name' => 'Rak B3',
        ]);
    }
}
