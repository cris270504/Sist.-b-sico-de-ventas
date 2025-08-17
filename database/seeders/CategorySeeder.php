<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Electrónica', 'description' => 'Dispositivos electrónicos y gadgets', 'active' => true],
            ['name' => 'Ropa', 'description' => 'Prendas de vestir para hombres y mujeres', 'active' => true],
            ['name' => 'Hogar', 'description' => 'Artículos para el hogar y cocina', 'active' => true],
        ]);
    }
}
