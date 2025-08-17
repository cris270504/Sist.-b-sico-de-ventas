<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            ['name' => 'Smartphone', 'description' => 'Teléfono móvil con Android', 'price' => 1200.50, 'stock' => 10, 'active' => true, 'category_id' => 1],
            ['name' => 'Camiseta', 'description' => 'Camiseta 100% algodón', 'price' => 45.90, 'stock' => 50, 'active' => true, 'category_id' => 2],
            ['name' => 'Licuadora', 'description' => 'Licuadora de 2 litros', 'price' => 300.00, 'stock' => 15, 'active' => true, 'category_id' => 3],
        ]);
    }
}
