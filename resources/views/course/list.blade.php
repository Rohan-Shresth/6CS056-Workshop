<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div><h1 class="text-2xl font-bold tracking-tight">Courses</h1><p class="mt-1 text-gray-600">Browse and manage available courses.</p></div>
    <a href="{{ route('courses.create') }}" class="inline-flex justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">Create Course</a>
    </div>
    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <div class="mb-5">
        <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." data-url="{{ route('courses.search') }}" data-show-url="{{ route('courses.show', ['course' => '__id__']) }}" data-edit-url="{{ route('courses.edit', ['course' => '__id__']) }}" data-destroy-url="{{ route('courses.destroy', ['course' => '__id__']) }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>
    <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-left text-sm">
        <thead>
            <tr>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">ID</th>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Name</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Duration</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Fee</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Difficulty</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Active</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr class="border-t border-gray-100 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td><td class="px-4 py-3">{{ $course->name }}</td><td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td><td class="whitespace-nowrap px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td><td class="px-4 py-3">{{ $course->difficulty }}</td><td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('courses.show', $course) }}">View</a>
                        <a class="ml-2 font-medium text-blue-700 hover:text-blue-900" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table></div></section>
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let courseSearchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`${searchInput.dataset.url}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Search failed (${response.status}).`);
                }

                const courses = await response.json();
                courseResults.replaceChildren();

                if (courses.length === 0) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 7;
                    cell.textContent = 'No courses found.';
                    row.append(cell);
                    courseResults.append(row);
                    return;
                }

                courses.forEach(course => courseResults.insertAdjacentHTML('beforeend', buildTableRow(course)));
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.replaceChildren();
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 7;
                cell.textContent = 'Unable to load courses. Please try again.';
                row.append(cell);
                courseResults.append(row);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);
            courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
            })[character]);
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const id = Number(course.id);
            return `
                <tr class="border-t border-gray-100 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${id}</td>
                    <td class="px-4 py-3">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${Number(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a class="font-medium text-blue-700 hover:text-blue-900" href="${searchInput.dataset.showUrl.replace('__id__', id)}">View</a>
                        <a class="ml-2 font-medium text-blue-700 hover:text-blue-900" href="${searchInput.dataset.editUrl.replace('__id__', id)}">Edit</a>
                        <form action="${searchInput.dataset.destroyUrl.replace('__id__', id)}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="cursor-pointer font-medium text-red-700 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>`;
        }
    </script>
</x-layouts.app>
