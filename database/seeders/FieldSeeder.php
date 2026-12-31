<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fields = [
            ['Lapangan Vinyl', 'vinyl', 180000],
            ['Lapangan Outdoor', 'synthetic_grass', 130000],
            ['Lapangan Sintetis 1', 'synthetic_grass', 130000],
            ['Lapangan Sintetis 2', 'synthetic_grass', 130000],
        ];

        foreach ($fields as [$name, $type, $price]) {
            \App\Models\Field::updateOrCreate(
                ['name' => $name],
                ['surface_type' => $type, 'price_per_hour' => $price],
            );
        }
    }
}
