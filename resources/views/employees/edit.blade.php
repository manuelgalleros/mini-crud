@extends('layouts.app')

@section('title', 'Edit '.$employee->full_name)

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="breadcrumbs mb-2 text-sm">
            <ul>
                <li><a href="{{ route('employees.index') }}">Employees</a></li>
                <li>{{ $employee->full_name }}</li>
            </ul>
        </div>

        <h1 class="mb-6 text-2xl font-semibold">Edit {{ $employee->full_name }}</h1>

        <form method="POST" action="{{ route('employees.update', $employee) }}" novalidate>
            @method('PUT')
            @include('employees._form', ['submitLabel' => 'Save changes'])
        </form>
    </div>
@endsection
