<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $employees = Employee::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'search' => $search,
            'total' => Employee::count(),
        ]);
    }

    public function create(): View
    {
        return view('employees.create', ['employee' => new Employee]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        return $this->runInTransaction(
            fn () => Employee::create($data)->full_name.' was added.',
            'The employee could not be added. Please try again.',
        );
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', ['employee' => $employee]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $data = $this->validated($request, $employee);

        return $this->runInTransaction(
            function () use ($employee, $data) {
                $employee->update($data);

                return "{$employee->full_name} was updated.";
            },
            'The changes could not be saved. Please try again.',
        );
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        return $this->runInTransaction(
            function () use ($employee) {
                $employee->delete();

                return "{$employee->full_name} was deleted.";
            },
            "{$employee->full_name} could not be deleted. Please try again.",
        );
    }

    /**
     * Run a write inside a database transaction. On success, go back to the
     * directory with the returned status message; on failure, roll back,
     * report the exception and return to the form with the user's input.
     *
     * @param  Closure(): string  $action
     */
    private function runInTransaction(Closure $action, string $failureMessage): RedirectResponse
    {
        try {
            $status = DB::transaction($action);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', $failureMessage);
        }

        return redirect()->route('employees.index')->with('status', $status);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Employee $employee = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employee)],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:255'],
        ]);
    }
}
