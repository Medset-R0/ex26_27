<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\IncidenceSeeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Activar la protecció d'assignació massiva $fillable[] i $guarded[]
        Model::reguard(); 

        $this->command->info('Executant Seeders ...');
        $this->call([ RoleSeeder::class,
                      UserSeeder::class,
                      IncidenceSeeder::class,
                      CategorySeeder::class, ]);

        $this->command->info('Executant Factories ...');
        User::factory(100)->create();

    }
}
