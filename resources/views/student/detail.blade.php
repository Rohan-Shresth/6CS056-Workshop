<x-layouts.app title="Student Details">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Student Details</h1>
    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <p><span class="block text-sm font-medium text-gray-500">ID</span><strong class="mt-1 block text-gray-900">{{ $student->id }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Name</span><strong class="mt-1 block text-gray-900">{{ $student->name }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Email</span><strong class="mt-1 block text-gray-900">{{ $student->email }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Phone</span><strong class="mt-1 block text-gray-900">{{ $student->phone }}</strong></p>
    <p class="md:col-span-2"><span class="block text-sm font-medium text-gray-500">Address</span><strong class="mt-1 block font-medium text-gray-900">{{ $student->address }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Date of Birth</span><strong class="mt-1 block text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</strong></p>
    <p><span class="block text-sm font-medium text-gray-500">Age</span><strong class="mt-1 block text-gray-900">{{ $student->age ?? 'Not available' }}</strong></p>
    </div><div class="mt-7 flex flex-wrap gap-3">
    <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Edit Student</a>
    <a href="{{ route('students.index') }}" class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 hover:bg-gray-300">Back to Students</a>
    </div></section>
</x-layouts.app>
