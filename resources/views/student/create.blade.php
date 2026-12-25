<x-layouts.app title="Create Student">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900">Create Student</h1>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <x-students.form :student="new \App\Models\Student()" />
        <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">Create Student</button>
        <a href="{{ route('students.index') }}" class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 transition hover:bg-gray-300">Cancel</a>
        </div>
    </form>
    </section>
</x-layouts.app>
