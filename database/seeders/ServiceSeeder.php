<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $services = [
            ['nom' => 'Makeup simple', 'prix' => 15000],
            ['nom' => 'Makeup mariage', 'prix' => 30000],
            ['nom' => 'Coiffure', 'prix' => 10000],
            ['nom' => 'Manucure', 'prix' => 5000],
            ['nom' => 'Pédicure', 'prix' => 7000],
            ['nom' => 'Soins du visage', 'prix' => 12000],
            ['nom' => 'Épilation visage', 'prix' => 8000],
            ['nom' => 'Épilation corps', 'prix' => 15000],
            // service hamamel
            ['nom' => 'Hamam prive', 'prix' => 25000],
            ['nom' => 'Hamam public', 'prix' => 30000],



        ];

        foreach ($services as $service) {
            \App\Models\Service::create($service);
        }

    }
}
