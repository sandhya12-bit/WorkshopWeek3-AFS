<aside class="w-full bg-slate-900 text-slate-100 md:flex md:min-h-screen md:w-64 md:shrink-0 md:flex-col">
    <div class="px-6 py-5 text-xl font-bold tracking-wide text-white">Training Institute</div>

    <nav class="flex-1 space-y-1 px-3 pb-4">
        <a href="/" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-slate-700 {{ request()->is('/') ? 'bg-slate-700' : '' }}">Home</a>

        @guest
            <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('login') ? 'bg-slate-700' : '' }}">Login</a>
            <a href="{{ route('register') }}" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('register') ? 'bg-slate-700' : '' }}">Register</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('courses.*') ? 'bg-slate-700' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-slate-700 {{ request()->routeIs('students.*') ? 'bg-slate-700' : '' }}">Students</a>
        @endauth
    </nav>

    @auth
        <div class="border-t border-slate-700 px-6 py-4">
            <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
            <p class="text-xs capitalize text-slate-400">{{ auth()->user()->role }}</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full rounded-md bg-slate-700 px-3 py-2 text-sm font-medium text-white hover:bg-slate-600">Log Out</button>
            </form>
        </div>
    @endauth
</aside>