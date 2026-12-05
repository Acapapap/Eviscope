
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('users.index') }}" class="hover:text-indigo-600">
                User Management
            </a>
            <span>/</span>
            <span>Create User</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Page Heading -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    Create User Account
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Provide access for a new system user
                </p>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Create User Form -->
                <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl p-6">

                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf

                        <div class="space-y-5">

                            <!-- Full Name -->
                            <div>
                                <label for="name"
                                    class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. Ahmad Rahman"
                                    required
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >

                                @error('name')
                                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-gray-700 mb-2">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="name@organisation.my"
                                    required
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >

                                @error('email')
                                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Username and Role -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <div>
                                    <label for="username"
                                        class="block text-sm font-medium text-gray-700 mb-2">
                                        Username
                                    </label>

                                    <input
                                        type="text"
                                        id="username"
                                        name="username"
                                        value="{{ old('username') }}"
                                        placeholder="Choose a username"
                                        required
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('username')
                                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="role"
                                        class="block text-sm font-medium text-gray-700 mb-2">
                                        Role
                                    </label>

                                    <select
                                        id="role"
                                        name="role"
                                        required
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >
                                        <option value="investigator"
                                            {{ old('role', 'investigator') === 'investigator' ? 'selected' : '' }}>
                                            Investigator
                                        </option>

                                        <option value="administrator"
                                            {{ old('role') === 'administrator' ? 'selected' : '' }}>
                                            Administrator
                                        </option>
                                    </select>

                                    @error('role')
                                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <!-- Generated Password -->
                            <div>
                                <label for="password"
                                    class="block text-sm font-medium text-gray-700 mb-2">
                                    Temporary Password
                                </label>

                                <div class="flex flex-col sm:flex-row gap-2">

                                    <input
                                        type="text"
                                        id="password"
                                        name="password"
                                        placeholder="Generate a temporary password"
                                        readonly
                                        required
                                        class="flex-1 rounded-lg border-gray-300 bg-gray-50 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    <button
                                        type="button"
                                        onclick="generatePassword()"
                                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg whitespace-nowrap"
                                    >
                                        Generate Password
                                    </button>

                                    <button
                                        type="button"
                                        onclick="copyPassword()"
                                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm rounded-lg"
                                    >
                                        Copy
                                    </button>

                                </div>

                                <p id="password-message"
                                    class="text-xs text-gray-500 mt-2">
                                    Click Generate Password to create a temporary password
                                </p>

                                @error('password')
                                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Form Buttons -->
                        <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">

                            <a href="{{ route('users.index') }}"
                                class="px-5 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg"
                            >
                                Create Account
                            </button>

                        </div>

                    </form>
                </div>

                <!-- Role Permissions -->
                <div class="bg-white border border-gray-200 rounded-xl p-6 h-fit">

                    <h2 class="text-base font-semibold text-gray-900 mb-4">
                        Role Permissions
                    </h2>

                    <!-- Investigator -->
                    <div class="border border-gray-200 bg-gray-50 rounded-lg p-4 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-2">
                            Investigator
                        </h3>

                        <p class="text-xs text-gray-500 leading-relaxed">
                            Manage cases, upload evidence, verify integrity,
                            run analysis, record findings and generate reports.
                        </p>
                    </div>

                    <!-- Administrator -->
                    <div class="border border-gray-200 bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-2">
                            Administrator
                        </h3>

                        <p class="text-xs text-gray-500 leading-relaxed">
                            Manage user accounts, configure detection rules
                            and monitor all investigation cases.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Password Generation and Copy Functions -->
    <script>
        function generatePassword() {
            const characters =
                'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%&*';

            const randomValues = new Uint32Array(16);
            crypto.getRandomValues(randomValues);

            let password = '';

            for (let i = 0; i < randomValues.length; i++) {
                password += characters[randomValues[i] % characters.length];
            }

            document.getElementById('password').value = password;

            const message = document.getElementById('password-message');

            message.textContent =
                'Password generated successfully. You can copy or regenerate it.';

            message.className = 'text-sm text-green-600 mt-2';
        }

    async function copyPassword() {
        const password = document.getElementById('password').value;
        const message = document.getElementById('password-message');

        if (!password) {
            message.textContent = 'Please generate a password first.';
            message.className = 'text-sm text-red-500 mt-2';
            return;
        }

        try {
            // Try the modern Clipboard API first
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(password);
            } else {
                // Fallback for insecure environments
                const temporaryInput = document.createElement('textarea');

                temporaryInput.value = password;
                temporaryInput.style.position = 'fixed';
                temporaryInput.style.opacity = '0';

                document.body.appendChild(temporaryInput);

                temporaryInput.select();

                const copied = document.execCommand('copy');

                document.body.removeChild(temporaryInput);

                if (!copied) {
                    throw new Error('Copy command failed');
                }
            }

            message.textContent = 'Password copied successfully!';
            message.className = 'text-sm text-green-600 mt-2';

        } catch (error) {
            message.textContent = 'Unable to copy password. Please copy manually.';
            message.className = 'text-sm text-red-500 mt-2';

            console.error('Clipboard error:', error);
        }
    }
    </script>

</x-app-layout>
