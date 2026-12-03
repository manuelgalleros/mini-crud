<?php

namespace Tests\Unit;

use App\Models\Employee;
use PHPUnit\Framework\TestCase;

class EmployeeTest extends TestCase
{
    public function test_full_name_joins_first_and_last_name(): void
    {
        $employee = new Employee(['first_name' => 'John', 'last_name' => 'Doe']);

        $this->assertSame('John Doe', $employee->full_name);
    }

    public function test_only_employee_fields_are_mass_assignable(): void
    {
        $employee = new Employee([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone_number' => '09171234567',
            'position' => 'Designer',
            'id' => 99,
        ]);

        $this->assertNull($employee->id);
        $this->assertSame('Designer', $employee->position);
    }
}
