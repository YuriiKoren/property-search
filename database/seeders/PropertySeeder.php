<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Property;
use Illuminate\Support\Facades\Storage;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = storage_path('app/property-data.csv');

        if (!file_exists($csvFile)) {
            $this->command->error('CSV file not found at: ' . $csvFile);
            return;
        }

        $handle = fopen($csvFile, 'r');
        $header = fgetcsv($handle); // Skip header row

        while (($data = fgetcsv($handle)) !== false) {
            Property::create([
                'name' => $data[0],
                'price' => (int) $data[1],
                'bedrooms' => (int) $data[2],
                'bathrooms' => (int) $data[3],
                'storeys' => (int) $data[4],
                'garages' => (int) $data[5],
            ]);
        }

        fclose($handle);

        $this->command->info('Properties seeded successfully!');
    }
}
