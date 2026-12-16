<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->value('id');

        $user = User::create([
            'first_name' => 'admin',
            'last_name'  => 'admin',
            'dni'       => '00000000A',
            'email'     => 'admin@footbaallib.com',
            'email_verified_at' => now(),
            'phone'     => '971123456',
            'password'  => '12345678',
            'role_id'   => $adminRole,
        ]);

        $jsonData = file_get_contents(env('APP_TEMP') . "ex2627.json");
        $usuaris = json_decode($jsonData, true);
        try {
            foreach ($usuaris['usuaris']['usuari'] as $usuari) {
                User::create([
                    'first_name' => $usuari['nom'],
                    'last_name'  => $usuari['llinatges'],
                    'dni'        => $usuari['dni'],
                    'email'      => $usuari['email'],
                    'email_verified_at' => now(),
                    'phone'      => $usuari['telefon'],
                    'password'   => Hash::make($usuari['password']),
                    'role_id'    => $adminRole,
                ]);
            }
        } catch (\Exception $e) {
            echo "Error al crear usuaris: " . $e->getMessage();
        }        
    }
}
