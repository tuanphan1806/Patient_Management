<?php

namespace Database\Factories;

use App\Models\MedicalRecord;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicalRecordFactory extends Factory
{
    protected $model = MedicalRecord::class;

    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'name' => $this->faker->name,
            'email' => $this->faker->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'age' => $this->faker->numberBetween(18, 80),
            'cccd' => $this->faker->unique()->numerify('0###########'),
            'service' => $this->faker->randomElement(['Khám tổng quát', 'Xét nghiệm máu', 'Siêu âm']),
            'exam_date' => $this->faker->dateTimeBetween('-2 months', 'now'),
            'cost' => $this->faker->numberBetween(200, 1500),
            'status' => $this->faker->randomElement(['Đã khám', 'Chưa khám']),
            'diagnosis' => $this->faker->sentence,
            'prescription' => $this->faker->words(3, true),
            'notes' => $this->faker->paragraph,
        ];
    }
}
