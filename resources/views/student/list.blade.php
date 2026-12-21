@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage the students enrolled at the institute.</p>
        </div>

        <a href="{{ route('students.create') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 md:w-auto">
            Create Student
        </a>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                autocomplete="off"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Email</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 px-4 py-3">
            <button type="button" id="student-previous" disabled class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>

            <span id="student-page" class="text-sm text-gray-600">Page 1</span>

            <button type="button" id="student-next" class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const studentTableBody = document.querySelector('#student-table-body');
    const studentSearch = document.querySelector('#student-search');

    // Pagination state
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    // Tailwind classes used for rows built by JavaScript
    const cellClass = 'whitespace-nowrap px-4 py-3 text-gray-700';
    const actionSecondary = 'inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100';
    const actionDanger = 'inline-flex cursor-pointer items-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-red-700';

    // Prevent XSS, since student data is user-provided
    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    async function loadStudents(page = 1) {
        // Abort the previous request if it is still running
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        // Current search value and page
        const search = studentSearch.value.trim();
        const params = new URLSearchParams({ search: search, page: page });

        try {
            const response = await fetch(`/students/data?${params}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: studentController.signal,
            });

            // fetch does not throw on 4xx/5xx, so check it ourselves
            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }

            const data = await response.json();

            // Render the rows and update the pagination state
            studentTableBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            // A cancelled request is expected, not a real error
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">Something went wrong. Please try again.</td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td>
                </tr>
            `;
        }

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-500">${student.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="${cellClass}">${escapeHtml(student.email)}</td>
                    <td class="${cellClass}">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 whitespace-nowrap">
                            <a href="/students/${student.id}" class="${actionSecondary}">View</a>
                            <a href="/students/${student.id}/edit" class="${actionSecondary}">Edit</a>

                            <form
                                action="/students/${student.id}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="${actionDanger}">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        // Disable Previous on the first page
        previousButton.disabled = currentStudentPage === 1;

        // Disable Next on the last page
        nextButton.disabled = currentStudentPage === lastStudentPage;

        // Display the current page
        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    // Load the first page when the page opens
    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    // Next button
    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    // Previous button
    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Debounced search, always starts from page 1
    studentSearch.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });
</script>
@endpush