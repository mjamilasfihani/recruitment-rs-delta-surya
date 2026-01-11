<?php

namespace Database\Factories;

use App\Enums\TypeGender;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @template TModel of \App\Models\Patient
 *
 * @extends Factory<TModel>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'doctor_id' => User::factory()->asDoctor(),
            'checkup_date' => ($now = now())->toDateString(),
            'name' => fake()->name(($gender = TypeGender::Female)->value),
            'age' => $age = rand(20, 60),
            'gender' => $gender,
            'date_of_birth' => $now->subYears($age)->toDateString(),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
        ];
    }

    /**
     * Indicate that the model's first name, last name and gender should an adam (male).
     */
    public function adam(): static
    {
        return $this->state(fn ($attributes) => [
            'name' => fake()->name(($gender = TypeGender::Male)->value),
            'gender' => $gender,
        ]);
    }
}
