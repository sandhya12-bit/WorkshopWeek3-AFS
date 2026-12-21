@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto mt-4 w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:mt-10 sm:p-8">
        <h1 class="mb-6 text-center text-2xl font-semibold text-gray-900">Register</h1>

        @include('partials.errors')

        <form action="{{ route('register.store') }}" method="POST" novalidate>
            @csrf

            <x-form-input name="name" label="Name" />

            <x-form-input name="email" label="Email" type="email" />

            <x-form-input name="password" label="Password" type="password" />

            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

            <button type="submit" class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Login</a>
        </p>
    </div>
@endsection