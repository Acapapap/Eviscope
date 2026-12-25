<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'EviScope') - EviScope</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-950 text-white flex flex-col shrink-0">

            <!-- Logo -->
            <div class="h-16 flex items-center px-5 border-b border-indigo-900">
                <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                    <span class="font-bold text-lg">E</span>
                </div>

                <span class="text-lg font-bold tracking-wide">
                    EviScope
                </span>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="text-xs uppercase tracking-wider text-indigo-300 px-3 mb-3">
                    Main Menu
                </p>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
                   {{ request()->routeIs('dashboard') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-900 hover:text-white' }}">

                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 10.5L12 3l9 7.5V21H3V10.5Z M9 21v-7h6v7" />
                    </svg>

                    Dashboard
                </a>

                @if(auth()->user()->role === 'administrator')

                <!-- User Management -->

                <a href="{{ route('users.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
                    {{ request()->routeIs('users.*') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-900 hover:text-white' }}">

                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2 M10 11a4 4 0 100-8 4 4 0 000 8 M20 8v6 M23 11h-6" />
                    </svg>

                    User Management
                </a>


                <!-- Case Monitoring -->

                <a href="{{ route('cases.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
                    {{ request()->routeIs('cases.*') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-900 hover:text-white' }}">

                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 7h7l2 2h9v11H3V7Z M3 7V5h7l2 2" />
                    </svg>

                    Case Monitoring
                </a>

                <!-- Detection Rules -->

                <a href="{{ route('detection-rules.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
                    {{ request()->routeIs('detection-rules.*') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-900 hover:text-white' }}">

                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z M9 12l2 2 4-4" />
                    </svg>

                    Detection Rules
                </a>

                <!-- Audit Trail -->

                <a href="{{ route('audit-trail.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
                    {{ request()->routeIs('audit-trail.*') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-900 hover:text-white' }}">

                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2" />
                    </svg>

                    Audit Trail
                </a>

                @else

                <!-- Investigator Menu -->
                <div class="flex items-center px-3 py-2.5 rounded-lg text-sm text-indigo-200">
                    Cases
                </div>

                <div class="flex items-center px-3 py-2.5 rounded-lg text-sm text-indigo-200">
                    Reports
                </div>

                @endif

            </nav>

            <!-- Sidebar Footer -->
            <div class="px-5 py-5 border-t border-indigo-900">

                <p class="text-sm font-medium text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-indigo-300 mt-1 capitalize">
                    {{ auth()->user()->role }}
                </p>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf

                    <button type="submit"
                        class="text-xs text-indigo-300 hover:text-white transition">
                        Log out
                    </button>
                </form>

            </div>

        </aside>


        <!-- Main Content -->
        <div class="flex-1 min-w-0 flex flex-col">

            <!-- Top Navigation -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">

                <div class="text-sm text-slate-500">
                    @yield('breadcrumb', 'Dashboard')
                </div>

                <div class="flex items-center gap-3">

                    <span class="text-sm text-slate-600 capitalize">
                        {{ auth()->user()->role }}
                    </span>

                    <div class="w-9 h-9 rounded-full bg-slate-200 flex items-center justify-center">
                        <span class="text-sm font-semibold text-slate-600">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>

                </div>

            </header>


            <!-- Page Heading -->
            @isset($header)
            <div class="px-6 py-5 bg-white border-b border-slate-200">
                {{ $header }}
            </div>
            @endisset


            <!-- Page Content -->
            <main class="flex-1 p-6">

                {{ $slot }}

            </main>

        </div>

    </div>

</body>

</html>