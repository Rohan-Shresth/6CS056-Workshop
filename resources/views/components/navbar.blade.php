<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
    <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">Training Institute</a>
    <div class="flex flex-wrap items-center gap-2">
        @auth
            <a href="{{ route('courses.index') }}" @class(['rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('courses.*')])>Courses</a>
            <a href="{{ route('students.index') }}" @class(['rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('students.*')])>Students</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-700">Log Out</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('register') }}" @class(['rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('register')])>Register</a>
            <a href="{{ route('login') }}" @class(['rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('login')])>Login</a>
        @endguest
    </div>
    </div>
</nav>
