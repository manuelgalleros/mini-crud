@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="breadcrumbs mb-2 text-sm">
        <ul>
            <li>Directory</li>
            <li>Employees</li>
        </ul>
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold">
                Employees
                <span class="badge badge-ghost badge-sm align-middle tabular-nums">{{ $total }}</span>
            </h1>
            <p class="mt-1 text-sm text-base-content/70">Everyone on the payroll, sorted by last name.</p>
        </div>

        <form method="GET" action="{{ route('employees.index') }}" role="search" class="join">
            <label class="input input-sm join-item">
                <i data-lucide="search" class="size-4" aria-hidden="true"></i>
                <input type="search" name="search" value="{{ $search }}" placeholder="Name, email or position" aria-label="Search employees" class="grow">
            </label>
            <button type="submit" class="btn btn-sm join-item">Search</button>
        </form>
    </div>

    <section class="rounded-box border border-base-300 bg-base-100">
        @if ($employees->isEmpty())
            <div class="flex flex-col items-center gap-3 px-6 py-16 text-center">
                <i data-lucide="users" class="size-8 text-base-content/50" aria-hidden="true"></i>
                @if ($search !== '')
                    <h2 class="font-semibold">No employees match “{{ $search }}”</h2>
                    <p class="max-w-sm text-sm text-base-content/70">Check the spelling, or search by email or position instead.</p>
                    <a href="{{ route('employees.index') }}" class="btn btn-sm">Clear search</a>
                @else
                    <h2 class="font-semibold">No employees yet</h2>
                    <p class="max-w-sm text-sm text-base-content/70">Add the first employee to start building the directory.</p>
                    <a href="{{ route('employees.create') }}" class="btn btn-sm btn-primary">
                        <i data-lucide="plus" class="size-4" aria-hidden="true"></i>
                        Add employee
                    </a>
                @endif
            </div>
        @else
            <div class="max-w-full overflow-x-auto">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th scope="col">Employee</th>
                            <th scope="col">Position</th>
                            <th scope="col">Phone</th>
                            <th scope="col" class="text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr class="hover:bg-base-200">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="avatar avatar-placeholder">
                                            <div class="w-8 rounded-full bg-base-300 text-base-content">
                                                <span class="text-xs">{{ strtoupper(mb_substr($employee->first_name, 0, 1).mb_substr($employee->last_name, 0, 1)) }}</span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-medium">{{ $employee->full_name }}</div>
                                            <div class="text-xs text-base-content/70">{{ $employee->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-ghost badge-sm">{{ $employee->position }}</span></td>
                                <td class="tabular-nums">{{ $employee->phone_number ?: '—' }}</td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        <div class="tooltip" data-tip="Edit">
                                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-ghost btn-square btn-sm" aria-label="Edit {{ $employee->full_name }}">
                                                <i data-lucide="pencil" class="size-4" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                        <div class="tooltip" data-tip="Delete">
                                            <button
                                                type="button"
                                                class="btn btn-ghost btn-square btn-sm"
                                                aria-label="Delete {{ $employee->full_name }}"
                                                data-delete-url="{{ route('employees.destroy', $employee) }}"
                                                data-delete-name="{{ $employee->full_name }}"
                                            >
                                                <i data-lucide="trash-2" class="size-4" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col items-center justify-between gap-3 border-t border-base-300 px-4 py-3 text-sm sm:flex-row">
                <p class="tabular-nums text-base-content/70">
                    Showing {{ $employees->firstItem() }}–{{ $employees->lastItem() }} of {{ $employees->total() }}
                </p>
                {{ $employees->links() }}
            </div>
        @endif
    </section>

    <dialog id="delete_modal" class="modal modal-bottom sm:modal-middle">
        <div class="modal-box">
            <h3 class="text-lg font-semibold">Delete employee?</h3>
            <p class="py-4 text-sm">
                <span id="delete_name" class="font-medium"></span> will be removed from the directory. This can’t be undone.
            </p>
            <div class="modal-action">
                <form method="dialog">
                    <button class="btn btn-sm">Cancel</button>
                </form>
                <form id="delete_form" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-error">
                        <i data-lucide="trash-2" class="size-4" aria-hidden="true"></i>
                        Delete
                    </button>
                </form>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <script>
        document.querySelectorAll('[data-delete-url]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('delete_form').action = button.dataset.deleteUrl;
                document.getElementById('delete_name').textContent = button.dataset.deleteName;
                document.getElementById('delete_modal').showModal();
            });
        });
    </script>
@endsection
