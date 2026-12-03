<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'maria.santos@example.com',
            'phone_number' => '09171234567',
            'position' => 'Accountant',
        ], $overrides);
    }

    public function test_home_redirects_to_the_employee_directory(): void
    {
        $this->get('/')->assertRedirect('/employees');
    }

    public function test_index_shows_empty_state_when_there_are_no_employees(): void
    {
        $this->get(route('employees.index'))
            ->assertOk()
            ->assertSee('No employees yet');
    }

    public function test_index_lists_employees_sorted_by_last_name(): void
    {
        Employee::factory()->create(['first_name' => 'Ana', 'last_name' => 'Zamora']);
        Employee::factory()->create(['first_name' => 'Ben', 'last_name' => 'Abad']);

        $this->get(route('employees.index'))
            ->assertOk()
            ->assertSeeInOrder(['Ben Abad', 'Ana Zamora']);
    }

    public function test_index_filters_by_search_term(): void
    {
        Employee::factory()->create(['first_name' => 'Ana', 'last_name' => 'Zamora', 'position' => 'Designer']);
        Employee::factory()->create(['first_name' => 'Ben', 'last_name' => 'Abad', 'position' => 'Engineer']);

        $this->get(route('employees.index', ['search' => 'design']))
            ->assertOk()
            ->assertSee('Ana Zamora')
            ->assertDontSee('Ben Abad');
    }

    public function test_index_shows_no_results_message_for_unmatched_search(): void
    {
        Employee::factory()->create();

        $this->get(route('employees.index', ['search' => 'nobody-matches-this']))
            ->assertOk()
            ->assertSee('No employees match');
    }

    public function test_create_page_renders(): void
    {
        $this->get(route('employees.create'))
            ->assertOk()
            ->assertSee('Add employee');
    }

    public function test_store_creates_an_employee(): void
    {
        $this->post(route('employees.store'), $this->validPayload())
            ->assertRedirect(route('employees.index'))
            ->assertSessionHas('status', 'Maria Santos was added.');

        $this->assertDatabaseHas('employees', $this->validPayload());
    }

    public function test_store_allows_an_empty_phone_number(): void
    {
        $this->post(route('employees.store'), $this->validPayload(['phone_number' => '']))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', ['email' => 'maria.santos@example.com', 'phone_number' => null]);
    }

    public function test_store_requires_the_mandatory_fields(): void
    {
        $this->post(route('employees.store'), [])
            ->assertSessionHasErrors(['first_name', 'last_name', 'email', 'position']);

        $this->assertDatabaseCount('employees', 0);
    }

    public function test_store_rejects_an_invalid_email(): void
    {
        $this->post(route('employees.store'), $this->validPayload(['email' => 'not-an-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_store_rejects_a_duplicate_email(): void
    {
        Employee::factory()->create(['email' => 'maria.santos@example.com']);

        $this->post(route('employees.store'), $this->validPayload())
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('employees', 1);
    }

    public function test_store_rolls_back_and_reports_an_error_when_saving_fails(): void
    {
        Employee::created(fn () => throw new RuntimeException('Simulated failure'));

        $this->from(route('employees.create'))
            ->post(route('employees.store'), $this->validPayload())
            ->assertRedirect(route('employees.create'))
            ->assertSessionHas('error')
            ->assertSessionHasInput('email', 'maria.santos@example.com');

        $this->assertDatabaseCount('employees', 0);
    }

    public function test_edit_page_shows_the_employee(): void
    {
        $employee = Employee::factory()->create(['first_name' => 'Maria', 'last_name' => 'Santos']);

        $this->get(route('employees.edit', $employee))
            ->assertOk()
            ->assertSee('Edit Maria Santos');
    }

    public function test_update_changes_the_employee(): void
    {
        $employee = Employee::factory()->create();

        $this->put(route('employees.update', $employee), $this->validPayload(['position' => 'Senior Accountant']))
            ->assertRedirect(route('employees.index'))
            ->assertSessionHas('status', 'Maria Santos was updated.');

        $this->assertSame('Senior Accountant', $employee->fresh()->position);
    }

    public function test_update_keeps_the_same_email_without_a_uniqueness_error(): void
    {
        $employee = Employee::factory()->create(['email' => 'maria.santos@example.com']);

        $this->put(route('employees.update', $employee), $this->validPayload())
            ->assertSessionHasNoErrors();
    }

    public function test_update_rejects_another_employees_email(): void
    {
        Employee::factory()->create(['email' => 'taken@example.com']);
        $employee = Employee::factory()->create();

        $this->put(route('employees.update', $employee), $this->validPayload(['email' => 'taken@example.com']))
            ->assertSessionHasErrors('email');
    }

    public function test_destroy_deletes_the_employee(): void
    {
        $employee = Employee::factory()->create(['first_name' => 'Maria', 'last_name' => 'Santos']);

        $this->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'))
            ->assertSessionHas('status', 'Maria Santos was deleted.');

        $this->assertModelMissing($employee);
    }

    public function test_missing_employee_returns_404(): void
    {
        $this->get(route('employees.edit', 999))->assertNotFound();
    }
}
