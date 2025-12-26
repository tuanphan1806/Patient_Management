<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => 'password', // sẽ được hash tự động bởi mutator
            'specialty' => $this->faker->randomElement([
                'Cardiology', 'Dermatology', 'ENT', 'Pediatrics', 'Neurology'
            ]),
            'phone' => $this->faker->phoneNumber,
            'bio' => $this->faker->sentence,
            'image' => $this->faker->imageUrl(200, 200, 'people', true, 'doctor'),
            'working_hours' => [
                'monday' => ['08:00', '17:00'],
                'tuesday' => ['08:00', '17:00'],
                'wednesday' => ['08:00', '17:00'],
                'thursday' => ['08:00', '17:00'],
                'friday' => ['08:00', '17:00'],
            ],
        ];
    }
}
