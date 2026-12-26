<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'EviScope Investigator') - EviScope</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900">

    <div class="min-h-screen flex">

        <!-- Investigator Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col shrink-0">

            <!-- Logo -->
            <div class="h-16 flex items-center px-5 border-b border-slate-800">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                    <span class="font-bold text-lg">E</span>
                </div>

                <span class="text-lg font-bold tracking-wide">
                    EviScope
                </span>
            </div>

            <!-- Navigation -->

            <nav class="flex-1 px-4 py-6 space-y-2">

                <!-- Dashboard -->
                <a href="{{ route('investigator.dashboard') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
        {{ request()->routeIs('investigator.dashboard') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <!-- Cases -->
                <a href="{{ route('investigator.cases.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
        {{ request()->routeIs('investigator.cases.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    Cases Management
                </a>

                {{-- Evidence --}}
                <a href="{{ route('investigator.evidence.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
    {{ request()->routeIs('investigator.evidence.*')
    ? 'bg-slate-800 text-white'
    : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    Evidence Management
                </a>

                {{-- Analysis --}}
                <a href="{{ route('investigator.analysis.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
    {{ request()->routeIs('investigator.analysis.*')
    ? 'bg-slate-800 text-white'
    : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    Evidence Analysis
                </a>

                <!-- Reports -->
                <a href="{{ route('investigator.reports.index') }}"
                    class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium
                {{ request()->routeIs('investigator.reports.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    Report Writing
                </a>

            </nav>


            <!-- Sidebar Footer -->
            <div class="px-5 py-5 border-t border-slate-800">

                <p class="text-sm font-medium text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-slate-400 mt-1">
                    Investigator
                </p>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf

                    <button type="submit"
                        class="text-xs text-slate-400 hover:text-white transition">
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

                    <span class="text-sm text-slate-600">
                        {{ auth()->user()->name }}
                    </span>

                    <div class="w-9 h-9 rounded-full bg-slate-200 flex items-center justify-center">
                        <span class="text-sm font-semibold text-slate-600">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>

                </div>

            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">

                {{ $slot }}

            </main>

        </div>

    </div>

</body>

</html>