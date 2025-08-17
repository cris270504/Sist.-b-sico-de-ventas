<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('customers')->insert([
            ['name' => 'Juan Pérez', 'phone' => '999111222', 'document_type' => 'DNI', 'document_number' => '12345678', 'active' => true],
            ['name' => 'María López', 'phone' => '988333444', 'document_type' => 'RUC', 'document_number' => '20123456789', 'active' => true],
            ['name' => 'Carlos Sánchez', 'phone' => '977555666', 'document_type' => 'DNI', 'document_number' => '19234512', 'active' => true],
        ]);
    }
}
