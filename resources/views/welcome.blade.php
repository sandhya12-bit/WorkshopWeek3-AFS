@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-6 text-center shadow-sm sm:p-10">
        <h1 class="text-3xl font-bold text-gray-900">Training Institute Management System</h1>

        <p class="mt-3 text-gray-600">
            Manage your courses and students in one place.
        </p>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            @guest
                <a href="{{ route('login') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                    Login
                </a>

                <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                    Register
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto">
                    View Courses
                </a>

                <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto">
                    View Students
                </a>
            @endauth
        </div>
    </div>
@endsection
