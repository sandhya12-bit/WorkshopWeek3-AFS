@php
    $link = 'rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-700 hover:text-white';
    $active = 'bg-gray-700 text-white';
@endphp

<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-5xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="/" class="text-lg font-bold tracking-tight">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="/" class="{{ $link }} {{ request()->is('/') ? $active : '' }}">Home</a>

            @guest
                <a href="{{ route('register') }}" class="{{ $link }} {{ request()->routeIs('register') ? $active : '' }}">Register</a>
                <a href="{{ route('login') }}" class="{{ $link }} {{ request()->routeIs('login') ? $active : '' }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}" class="{{ $link }} {{ request()->routeIs('courses.*') ? $active : '' }}">Courses</a>
                <a href="{{ route('students.index') }}" class="{{ $link }} {{ request()->routeIs('students.*') ? $active : '' }}">Students</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $link }} cursor-pointer">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>