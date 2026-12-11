<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeResponsibilitiesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_owner_can_assign_a_specialization_when_creating_an_employee(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();

        $this->actingAs($owner)
            ->post(route('owner.employees.store'), [
                'name' => 'Nadia Procurement',
                'email' => 'nadia.procurement@example.test',
                'phone' => '081200000001',
                'role' => 'karyawan',
                'employee_type' => 'pengadaan',
                'job_title' => 'Pengadaan dan Persiapan',
                'password' => 'secret123',
            ])
            ->assertRedirect();

        $employee = User::where('email', 'nadia.procurement@example.test')->firstOrFail();

        $this->assertSame('karyawan', $employee->role);
        $this->assertSame('pengadaan', $employee->employee_type);
    }

    public function test_owner_cannot_assign_an_unknown_employee_specialization(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();

        $response = $this->actingAs($owner)
            ->from(route('owner.employees.index'))
            ->post(route('owner.employees.store'), [
                'name' => 'Nadia Procurement',
                'email' => 'nadia.invalid@example.test',
                'role' => 'karyawan',
                'employee_type' => 'kasir',
                'job_title' => 'Kasir',
                'password' => 'secret123',
            ]);

        $response->assertSessionHasErrors('employee_type');
        $this->assertDatabaseMissing('users', ['email' => 'nadia.invalid@example.test']);
    }
}
