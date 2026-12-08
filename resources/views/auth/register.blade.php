@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="card">
        <h1>Register</h1>

        @include('partials.errors')

        <form action="{{ route('register.store') }}" method="POST" novalidate>
            @csrf

            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
@endsection