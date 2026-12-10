<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    <div class="field">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." data-url="{{ route('courses.search') }}" data-show-url="{{ route('courses.show', ['course' => '__id__']) }}" data-edit-url="{{ route('courses.edit', ['course' => '__id__']) }}" data-destroy-url="{{ route('courses.destroy', ['course' => '__id__']) }}">
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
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
                <tr>
                    <td>${id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${Number(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="${searchInput.dataset.showUrl.replace('__id__', id)}">View</a>
                        <a href="${searchInput.dataset.editUrl.replace('__id__', id)}">Edit</a>
                        <form action="${searchInput.dataset.destroyUrl.replace('__id__', id)}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>`;
        }
    </script>
</x-layouts.app>
