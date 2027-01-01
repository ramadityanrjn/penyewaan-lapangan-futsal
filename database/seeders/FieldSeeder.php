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
            ['Lapangan Vinyl', 'vinyl', 180000, 'Lapangan vinyl dengan kualitas tinggi', 'fields/5EHMYWs6KZhrTKY2TXNgKxfPD8QBUsC10KbuuEIT.jpg'],
            ['Lapangan Sintetis Outdoor', 'synthetic_grass', 130000, 'Lapangan sintetis outdoor', 'fields/80UCRcxgReMfQa3XHGx90yXelIUT99ELT5E7tD3z.jpg'],
            ['Lapangan Sintetis Indoor', 'synthetic_grass', 130000, 'Rumput Sintetis Premium, Lampu LED, Ruang Ganti', 'fields/ybPcX51sYNyiyO6V169Q2l3HcRqjhC4tb0MTBP7o.jpg'],
        ];

        foreach ($fields as [$name, $type, $price, $description, $photo]) {
            \App\Models\Field::updateOrCreate(
                ['fields_name' => $name],
                ['type' => $type, 'price_per_hour' => $price],  
                ['description' => $description ?? null],
                ['photo' => $photo ?? null]
            );
        }
    }
}
