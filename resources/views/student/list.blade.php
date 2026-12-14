@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            autocomplete="off"
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" disabled>Previous</button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next">Next</button>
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
                    <td colspan="5">Something went wrong. Please try again.</td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>

                        <form
                            action="/students/${student.id}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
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