<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="wireframe">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Employees') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 font-sans text-base-content antialiased">
    <header class="border-b border-base-300 bg-base-100">
        <div class="navbar mx-auto max-w-5xl px-4">
            <div class="navbar-start">
                <a href="{{ route('employees.index') }}" class="btn btn-ghost text-base font-semibold">
                    <i data-lucide="users" class="size-4" aria-hidden="true"></i>
                    Employee directory
                </a>
            </div>
            <div class="navbar-end">
                <a href="{{ route('employees.create') }}" class="btn btn-sm btn-primary">
                    <i data-lucide="plus" class="size-4" aria-hidden="true"></i>
                    Add employee
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
        @if (session('error'))
            <div role="alert" class="alert alert-error alert-soft mb-6">
                <i data-lucide="triangle-alert" class="size-4" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @if (session('status'))
        <div class="toast toast-end toast-bottom z-50" role="status">
            <div class="alert alert-success alert-soft">
                <i data-lucide="circle-check" class="size-4" aria-hidden="true"></i>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif
</body>
</html>
