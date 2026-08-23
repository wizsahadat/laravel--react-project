<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = require __DIR__.'/data_categories.php';

        foreach ($rows as $row) {
            Category::updateOrCreate(['category_id' => $row['category_id']], $row);
        }
    }
}
