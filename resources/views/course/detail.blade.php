<x-layouts.app title="Course Details">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Course Details</h1>
    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <p><span class="block text-sm font-medium text-gray-500">ID</span><strong class="mt-1 block text-gray-900">{{ $course->id }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Name</span><strong class="mt-1 block text-gray-900">{{ $course->name }}</strong></p>
    <p class="md:col-span-2"><span class="block text-sm font-medium text-gray-500">Description</span><strong class="mt-1 block font-medium text-gray-900">{{ $course->description }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Duration</span><strong class="mt-1 block text-gray-900">{{ $course->duration }} weeks</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Fee</span><strong class="mt-1 block text-gray-900">{{ number_format((float) $course->fee, 2) }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Difficulty</span><strong class="mt-1 block text-gray-900">{{ $course->difficulty }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Active</span><strong class="mt-1 block text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</strong></p>
    </div><div class="mt-7 flex flex-wrap gap-3">
    <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Edit Course</a>
    <a href="{{ route('courses.index') }}" class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 hover:bg-gray-300">Back to Courses</a>
    </div></section>
</x-layouts.app>
