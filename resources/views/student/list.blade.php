<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div><h1 class="text-2xl font-bold tracking-tight">Students</h1><p class="mt-1 text-gray-600">Browse and manage student records.</p></div>
    <a href="{{ route('students.create') }}" class="inline-flex justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition hover:bg-blue-700">Create Student</a>
    </div>
    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <div class="mb-5"><label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." data-url="{{ route('students.data') }}" data-show-url="{{ route('students.show', ['student' => '__id__']) }}" data-edit-url="{{ route('students.edit', ['student' => '__id__']) }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div><div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm">
        <thead>
            <tr>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">ID</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Name</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Email</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Phone</th><th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table></div>
    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3" aria-label="Student pages">
        <button type="button" id="student-previous" class="cursor-pointer rounded-md bg-gray-200 px-3 py-2 font-medium text-gray-800 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
        <span id="student-page" aria-live="polite" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" class="cursor-pointer rounded-md bg-gray-200 px-3 py-2 font-medium text-gray-800 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50" disabled>Next</button>
    </div></section>
    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            const params = new URLSearchParams({ page: String(page) });
            const search = studentSearch.value.trim();
            if (search) {
                params.set('search', search);
            }

            try {
                const response = await fetch(`${studentSearch.dataset.url}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed (${response.status}).`);
                }

                const data = await response.json();
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                studentTableBody.innerHTML = renderStudents(data);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentTableBody.replaceChildren();
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.textContent = 'Unable to load students. Please try again.';
                row.append(cell);
                studentTableBody.append(row);
            }
        }

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
            })[character]);
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td class="px-4 py-4 text-gray-500" colspan="5">No students found.</td></tr>';
            }

            return data.students.map(student => {
                const id = Number(student.id);
                return `<tr>
                    <td class="whitespace-nowrap border-t border-gray-100 px-4 py-3">${id}</td>
                    <td class="border-t border-gray-100 px-4 py-3">${escapeHtml(student.name)}</td>
                    <td class="border-t border-gray-100 px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap border-t border-gray-100 px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap border-t border-gray-100 px-4 py-3">
                        <a class="font-medium text-blue-700 hover:text-blue-900" href="${studentSearch.dataset.showUrl.replace('__id__', id)}">View</a>
                        <a class="ml-2 font-medium text-blue-700 hover:text-blue-900" href="${studentSearch.dataset.editUrl.replace('__id__', id)}">Edit</a>
                    </td>
                </tr>`;
            }).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));

        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearch.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
