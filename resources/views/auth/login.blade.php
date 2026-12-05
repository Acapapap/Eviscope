<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In | EviScope</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <!-- Left Branding Panel -->
        <div class="bg-slate-900 flex items-center px-8 py-16 lg:px-16">

            <div class="max-w-lg">

                <!-- Logo -->
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg"></div>

                    <h1 class="text-2xl font-bold text-white">
                        EviScope
                    </h1>
                </div>

                <!-- Description -->
                <p class="text-slate-300 text-sm leading-relaxed mb-4">
                    Digital forensic investigation platform for phishing and
                    AI-generated impersonation scams.
                </p>

                <p class="text-slate-400 text-xs leading-relaxed">
                    Manage cases, preserve evidence integrity with SHA-256,
                    analyse suspicious content and generate investigation reports.
                </p>

            </div>
        </div>


        <!-- Right Login Panel -->
        <div class="flex items-center justify-center px-6 py-12">

            <div class="w-full max-w-md">

                <div class="bg-white border border-slate-200 rounded-xl p-7 shadow-sm">

                    <!-- Heading -->
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-slate-900">
                            Sign in
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Use your registered credentials to continue.
                        </p>
                    </div>


                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-4">

                            <label for="email"
                                class="block text-xs font-medium text-slate-700 mb-2">
                                Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Enter your email"
                                class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            >

                            @if ($errors->get('email'))
                                <div class="mt-2 rounded-md border border-red-200 bg-red-50 px-3 py-2">
                                    @foreach ($errors->get('email') as $error)
                                        <p class="text-xs text-red-600">
                                            {{ $error }}
                                        </p>
                                    @endforeach
                                </div>
                            @endif

                        </div>


                        <!-- Password -->
                        <div class="mb-4">

                            <label for="password"
                                class="block text-xs font-medium text-slate-700 mb-2">
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            >

                            @if ($errors->get('password'))
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $errors->first('password') }}
                                </p>
                            @endif

                        </div>


                        <!-- Remember Me -->
                        <div class="flex items-center mb-6">

                            <input
                                id="remember"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            >

                            <label for="remember"
                                class="ml-2 text-sm text-slate-600">
                                Remember me
                            </label>

                        </div>


                        <!-- Login Button -->
                        <button
                            type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 rounded-md transition duration-200">
                            Log in
                        </button>

                    </form>


                    <!-- Forgot Password -->
                    @if (Route::has('password.request'))
                        <div class="mt-4 text-center">
                            <a href="{{ route('password.request') }}"
                                class="text-xs text-slate-500 hover:text-blue-600">
                                Forgot your password?
                            </a>
                        </div>
                    @endif


                    <!-- Footer -->
                    <p class="text-xs text-slate-400 mt-6 leading-relaxed">
                    </p>

                </div>

            </div>

        </div>

    </div>

</body>
</html>