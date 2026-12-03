@extends('layouts.app')

@section('title', 'Add employee')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="breadcrumbs mb-2 text-sm">
            <ul>
                <li><a href="{{ route('employees.index') }}">Employees</a></li>
                <li>New</li>
            </ul>
        </div>

        <h1 class="mb-6 text-2xl font-semibold">Add employee</h1>

        <form method="POST" action="{{ route('employees.store') }}" novalidate>
            @include('employees._form', ['submitLabel' => 'Add employee'])
        </form>
    </div>
@endsection
