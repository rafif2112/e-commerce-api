<?php

namespace Database\Seeders;

use App\Models\product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Pancingan Gacor',
                'description' => 'Joran pancing kuat dan lentur untuk hasil maksimal',
                'price' => 350000,
                'stock' => 15,
            ],
            [
                'name' => 'Kail Pasti dapat',
                'description' => 'Kail tajam anti karat isi 10 pcs',
                'price' => 45000,
                'stock' => 50,
            ],
            [
                'name' => 'Sepatu Lari',
                'description' => 'Sepatu ringan untuk running',
                'price' => 500000,
                'stock' => 10,
            ],
        ];

        foreach ($products as $data) {
            product::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
