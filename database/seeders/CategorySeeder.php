<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonData = file_get_contents(env('APP_TEMP') . 'ex2627.json');
        $categories = json_decode($jsonData, true);

        try {
            foreach ($categories['category'] as $category) {
                $newCategory = Category::create([
                    'name' => $category['category'],
                ]);
            }
        } catch (\Exception $e) {
            $this->command->info("Error al processar la categoria '{$category['category']}': " . $e->getMessage());
        }
    }
}
