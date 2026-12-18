@props(['course'])

@php
    $difficultyClasses = match ($course->difficulty) {
        'Easy' => 'bg-green-100 text-green-800',
        'Medium' => 'bg-yellow-100 text-yellow-800',
        'Hard' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp

<article data-course-card="{{ $course->id }}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
    <div class="flex items-start justify-between gap-3">
        <h2 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h2>
        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-medium {{ $difficultyClasses }}">{{ $course->difficulty }}</span>
    </div>

    <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-gray-600">{{ $course->description ?: 'No description provided.' }}</p>

    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-700">
        <span><span class="text-gray-500">Duration:</span> {{ $course->duration }} weeks</span>
        <span><span class="text-gray-500">Fee:</span> {{ number_format($course->fee, 2) }}</span>
        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span>
    </div>

    <div class="mt-5 flex gap-2 border-t border-gray-100 pt-4">
        <a href="{{ route('courses.show', $course) }}" class="rounded-md bg-blue-50 px-3 py-1.5 text-sm font-medium text-blue-700 hover:bg-blue-100">View</a>
        <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-amber-50 px-3 py-1.5 text-sm font-medium text-amber-700 hover:bg-amber-100">Edit</a>
        <button type="button" data-id="{{ $course->id }}" onclick="openDeleteModal(this)" class="rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
    </div>
</article>