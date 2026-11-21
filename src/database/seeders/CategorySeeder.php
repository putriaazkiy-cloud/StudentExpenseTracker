<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Uang Saku', 'Makan', 'Transportasi', 'Buku', 'Kuota Internet', 'Kebutuhan Kuliah', 'Lainnya'] as $name) {
            \App\Models\Category::firstOrCreate(['name' => $name]);
        }
    }
}
