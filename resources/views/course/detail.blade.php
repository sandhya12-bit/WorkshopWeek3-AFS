@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Course Details</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->id }}</dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->name }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->description }}</dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Duration</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->duration }} weeks</dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->difficulty }}</dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Active</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                    Back to Courses
                </a>
            </div>
        </div>
    </div>
@endsection