@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="mb-0">Courses</h1>

        <a href="{{ route('courses.create') }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Course</a>
    </div>

    <x-searchbar id="search" placeholder="Search courses..." />

    <div id="course-results" class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($courses as $course)
            <x-course-card :course="$course" />
        @empty
            <p class="col-span-full rounded-lg bg-white p-8 text-center text-gray-500 shadow-sm">No courses found.</p>
        @endforelse
    </div>

    <x-modal id="course-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush