@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="card">
        <h1>Login</h1>

        @if ($errors->any())
            <ul class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <p>
                <label>Email</label><br>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </p>
            <p>
                <label>Password</label><br>
                <input type="password" name="password" required>
            </p>
            <button type="submit">Login</button>
        </form>
    </div>
@endsection