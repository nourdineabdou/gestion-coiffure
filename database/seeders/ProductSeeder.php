<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $products = [
        ['nom' => 'Fond de teint', 'prix' => 8000, 'stock' => 20],
        ['nom' => 'Rouge à lèvres', 'prix' => 4000, 'stock' => 30],
        ['nom' => 'Crème visage', 'prix' => 6000, 'stock' => 15],
        ['nom' => 'Shampoing', 'prix' => 3500, 'stock' => 25],
        // Sbouh liblouh
        ['nom'=>"Sbouh liblouh",'prix'=>5000,'stock'=>10]
        //mousamina tourkiya
        ,['nom'=>"Mousamina tourkiya",'prix'=>15000,'stock'=>5]
        // creme visage
        ,['nom'=>"Crème visage hydratante",'prix'=>7000,'stock'=>12]
    ];

    foreach ($products as $product) {
        \App\Models\Product::create($product);
    }
    }
}
