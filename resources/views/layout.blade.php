<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
    <nav aria-label="Main navigation" class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>
        <div class="flex flex-wrap items-center gap-2">
        @auth
            <a class="rounded-md px-3 py-2 font-medium hover:bg-gray-700" href="{{ route('courses.index') }}">Courses</a>
            <a class="rounded-md px-3 py-2 font-medium hover:bg-gray-700" href="{{ route('students.index') }}">Students</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button class="cursor-pointer rounded-md px-3 py-2 font-medium hover:bg-gray-700" type="submit">Log Out</button>
            </form>
        @endauth
        @guest
            <a class="rounded-md px-3 py-2 font-medium hover:bg-gray-700" href="{{ route('register') }}">Register</a>
            <a class="rounded-md px-3 py-2 font-medium hover:bg-gray-700" href="{{ route('login') }}">Login</a>
        @endguest
        </div></div>
    </nav>
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        @if (session('success'))
            <div class="my-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="my-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-800" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
