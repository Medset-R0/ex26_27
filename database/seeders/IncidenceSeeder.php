<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Incidence;

class IncidenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonData = file_get_contents(env('APP_TEMP') . 'ex2627.json');
        $incidences = json_decode($jsonData, true);

        foreach ($incidences['incidences'] as $incidence) {
            try {
                $newIncidence = Incidence::create([
                    'title' => $incidence['title'],
                    'description' => $incidence['description'],
                    'status' => $incidence['status'],
                    'priority' => $incidence['priority'],
                    'user_id' => User::where('dni', $incidence['user_dni'])->value('id'),
                    'category_id' => Category::where('name', $incidence['category'])->value('id'),
                ]);
            } catch (\Exception $e) {
                $this->command->info("Error al processar la incidencia '{$incidence['title']}': " . $e->getMessage());
            }
        }
    }
}
