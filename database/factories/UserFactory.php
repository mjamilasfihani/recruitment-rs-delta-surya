<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @template TModel of \App\Models\User
 *
 * @extends Factory<TModel>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'type' => User::TYPE_CLIENT,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's type should be an administrator.
     */
    public function administrator(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => User::TYPE_ADMIN,
        ]);
    }

    /**
     * Indicate that the model's type should be a doctor.
     */
    public function asDoctor(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => User::TYPE_DOCTOR,
        ]);
    }

    /**
     * Indicate that the model's type should be a pharmacist.
     */
    public function asPharmacist(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => User::TYPE_PHARMACIST,
        ]);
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
