@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto mt-4 w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:mt-10 sm:p-8">
        <h1 class="mb-6 text-center text-2xl font-semibold text-gray-900">Login</h1>

        @if ($errors->any())
            <ul class="mb-4 list-disc space-y-1 rounded-md border border-red-200 bg-red-50 py-3 pl-8 pr-4 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <x-form-input name="email" label="Email" type="email" required />

            <x-form-input name="password" label="Password" type="password" required />

            <button type="submit" class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Register</a>
        </p>
    </div>
@endsection