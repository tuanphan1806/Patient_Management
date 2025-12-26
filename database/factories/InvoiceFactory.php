<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\MedicalRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'patient_name' => $this->faker->name,
            'exam_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'phone' => $this->faker->phoneNumber,
            'cost' => $this->faker->numberBetween(100, 1000),
            'invoice_date' => now(),
            'total_amount' => $this->faker->numberBetween(100, 1500),
            'status' => $this->faker->randomElement(['Đã thanh toán', 'Chưa thanh toán']),
            'medical_record_id' => MedicalRecord::factory(),
            'services_medicines' => [
                [
                    'name' => 'Khám tổng quát',
                    'type' => 'service',
                    'price' => 300,
                ],
                [
                    'name' => 'Paracetamol 500mg',
                    'type' => 'medicine',
                    'price' => 50,
                ],
            ],
        ];
    }
}
