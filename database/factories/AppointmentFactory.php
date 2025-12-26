<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(), // Tự động tạo bác sĩ liên kết
            'name' => $this->faker->name,
            'email' => $this->faker->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'age' => $this->faker->numberBetween(18, 70),
            'cccd' => $this->faker->numerify('###########'),
            'appointment_date' => $this->faker->dateTimeBetween('+1 day', '+1 month'),
            'shift' => $this->faker->randomElement(['morning', 'afternoon', 'evening']),
            'description' => $this->faker->sentence,
            'status' => $this->faker->randomElement(['pending', 'completed', 'cancelled']),
        ];
    }
}
