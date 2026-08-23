<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $rows = require __DIR__.'/data_medicines.php';

        foreach ($rows as $row) {
            Medicine::updateOrCreate(['medicine_id' => $row['medicine_id']], $row);
        }
    }
}
