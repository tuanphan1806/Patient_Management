<?php

namespace Database\Factories;

use App\Models\Support;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupportFactory extends Factory
{
    protected $model = Support::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'age' => $this->faker->numberBetween(18, 70),
            'phone' => $this->faker->phoneNumber,
            'email' => $this->faker->safeEmail,
            'message' => $this->faker->sentence(10),
        ];
    }
}
