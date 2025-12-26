<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin; // ✅ Khai báo kiểu dữ liệu

    protected function setUp(): void
    {
        parent::setUp();

        // Tạo tài khoản admin
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($this->admin); // Giả lập đăng nhập
    }

    /** @test */
    public function it_can_show_doctor_list()
    {
        $doctor = Doctor::factory()->create();

        $response = $this->get(route('admin.doctors.index'));

        $response->assertStatus(200);
        $response->assertSee($doctor->name);
    }

    /** @test */
    public function it_can_store_a_new_doctor()
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('doctor.jpg');

        $data = [
            'name' => 'Dr. John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'specialty' => 'Cardiology',
            'phone' => '123456789',
            'bio' => 'Experienced doctor',
            'image' => $image,
            'working_hours' => [
                ['day' => 'Monday', 'shift' => 'morning'],
                ['day' => 'Tuesday', 'shift' => 'afternoon'],
            ],
        ];

        $response = $this->post(route('admin.doctors.store'), $data);

        $response->assertRedirect(route('admin.doctors.index'));
        $this->assertDatabaseHas('doctors', ['email' => 'john@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }

    /** @test */
    public function it_can_update_a_doctor()
    {
        $doctor = Doctor::factory()->create([
            'email' => 'dr@update.com',
        ]);
        User::factory()->create([
            'email' => 'dr@update.com',
        ]);

        $data = [
            'name' => 'Updated Name',
            'email' => 'dr@update.com',
            'specialty' => 'Dermatology',
            'phone' => '987654321',
            'bio' => 'Updated bio',
            'working_hours' => [
                ['day' => 'Wednesday', 'shift' => 'morning'],
            ],
        ];

        $response = $this->post(route('admin.doctors.update', $doctor->id), $data);

        $response->assertRedirect(route('admin.doctors.index'));
        $this->assertDatabaseHas('doctors', ['name' => 'Updated Name']);
    }

    /** @test */
    public function it_can_delete_a_doctor()
    {
        $doctor = Doctor::factory()->create(['email' => 'delete@doc.com']);
        User::factory()->create(['email' => 'delete@doc.com']);

        $response = $this->delete(route('admin.doctors.destroy', $doctor->id));

        $response->assertRedirect(route('admin.doctors.index'));
        $this->assertDatabaseMissing('doctors', ['email' => 'delete@doc.com']);
        $this->assertDatabaseMissing('users', ['email' => 'delete@doc.com']);
    }

    /** @test */
    public function it_can_approve_an_appointment()
    {
        $appointment = Appointment::factory()->create(['status' => 'pending']);

        $response = $this->put(route('admin.appointments.approve', $appointment->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'approved',
        ]);
    }

    /** @test */
    public function it_can_reject_an_appointment()
    {
        $appointment = Appointment::factory()->create(['status' => 'pending']);

        $response = $this->put(route('admin.appointments.reject', $appointment->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'rejected',
        ]);
    }

    /** @test */
    public function test_it_can_store_appointment()
    {
        $doctor = Doctor::factory()->create();

        $data = [
            'name' => 'Nguyễn Văn A',
            'email' => 'vana@example.com',
            'phone' => '0909999999',
            'age' => 30,
            'cccd' => '123456789012',
            'appointment_date' => now()->addDays(3)->format('Y-m-d'),
            'shift' => 'morning',
            'description' => 'Kiểm tra định kỳ',
            'doctor_id' => $doctor->id,
            'specialty' => $doctor->specialty,
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.appointments.store'), $data);

        $response->assertRedirect(route('admin.appointments.index'));
        $this->assertDatabaseHas('appointments', ['email' => 'vana@example.com']);
    }
}
