@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Edit Student</h1>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <x-form-input name="name" label="Name" :value="$student->name" />

            <x-form-input name="email" label="Email" type="email" :value="$student->email" />

            <x-form-input name="phone" label="Phone" :value="$student->phone" />

            <x-form-textarea name="address" label="Address" :value="$student->address" />

            <x-form-input
                name="date_of_birth"
                label="Date of Birth"
                type="date"
                :value="$student->date_of_birth?->format('Y-m-d')"
            />

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                    Update Student
                </button>

                <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                    Back to Students
                </a>
            </div>
        </form>
    </div>
@endsection
