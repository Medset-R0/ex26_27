<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstname();
        $surname1 = fake()->lastName();
        $surname2 = fake()->lastName();
        $dni = fake()->unique()->regexify('[0-9]{8}[A-Z]');
        $email = strtolower( Str::slug(mb_substr($firstName, 0, 1) . 
                                        $surname1 . 
                                        mb_substr($surname2, 0, 1)) . 
                                        '@footballib.com' );
        $phone = fake()->phoneNumber();
        $password = Hash::make('12345678');
        $role_id = Role::where('name', 'visitant')->value('id');
        return [
            'first_name' => $firstName,
            'last_name' => $surname1 . ' ' . $surname2,
            'dni' => $dni,
            'email' => $email,
            'phone' => $phone,
            'email_verified_at' => now(),
            'password' => $password,
            'role_id' => $role_id,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
