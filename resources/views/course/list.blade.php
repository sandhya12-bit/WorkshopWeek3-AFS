@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    @php
        $actionSecondary = 'inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100';
        $actionDanger = 'inline-flex cursor-pointer items-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-red-700';
    @endphp

    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage the courses offered by the institute.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 md:w-auto">
            Create Course
        </a>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Active</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="{{ $actionSecondary }}">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="{{ $actionSecondary }}">Edit</a>

                                    <form
                                        action="{{ route('courses.destroy', $course) }}"
                                        method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to delete this record?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="{{ $actionDanger }}">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;          // used for debouncing
    let searchController = null; // used to cancel the previous request

    // Tailwind classes used for rows built by JavaScript
    const cellClass = 'whitespace-nowrap px-4 py-3 text-gray-700';
    const actionSecondary = 'inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100';
    const actionDanger = 'inline-flex cursor-pointer items-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-red-700';

    async function searchCourses(search) {
        // Cancel the previous request if it is still running
        if (searchController) {
            searchController.abort();
        }
        searchController = new AbortController();

        // Build the query string: ?search=...
        const params = new URLSearchParams({ search: search });

        try {
            const response = await fetch(`/courses/search?${params}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: searchController.signal,
            });

            // fetch does not throw on 4xx/5xx, so check it ourselves
            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            // A cancelled request is expected, not a real error
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Something went wrong. Please try again.</td>
                </tr>
            `;
        }
    }

    // Debounce: wait 300ms after the user stops typing
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value.trim());
        }, 300);
    });

    // Prevent XSS, since course names are user-provided
    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    function buildTableRow(course) {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        const fee = Number(course.fee).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });

        return `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3 text-gray-500">${course.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                <td class="${cellClass}">${course.duration} weeks</td>
                <td class="${cellClass}">${fee}</td>
                <td class="${cellClass}">${escapeHtml(course.difficulty)}</td>
                <td class="${cellClass}">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="${actionSecondary}">View</a>
                        <a href="/courses/${course.id}/edit" class="${actionSecondary}">Edit</a>

                        <form
                            action="/courses/${course.id}"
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
    }
</script>
@endpush