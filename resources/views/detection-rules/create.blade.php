<x-app-layout>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Page Heading -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Create Detection Rule
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Add a new rule to identify suspicious phishing and impersonation indicators.
                </p>
            </div>

            <!-- Form Card -->
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-8">

                <form method="POST" action="{{ route('detection-rules.store') }}">
                    @csrf

                    <div class="space-y-6">

                        <!-- Rule Name -->
                        <div>
                            <label for="rule_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Rule Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="rule_name"
                                name="rule_name"
                                value="{{ old('rule_name') }}"
                                placeholder="e.g. Suspicious URL Detection"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >
                            @error('rule_name')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea
                                id="description"
                                name="description"
                                rows="3"
                                placeholder="Describe what this rule detects..."
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Indicator Type and Severity -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label for="indicator_type" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Indicator Type <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="indicator_type"
                                    name="indicator_type"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                >
                                    <option value="">Select indicator type</option>
                                    <option value="URL" @selected(old('indicator_type') === 'URL')>URL</option>
                                    <option value="Domain" @selected(old('indicator_type') === 'Domain')>Domain</option>
                                    <option value="Email content" @selected(old('indicator_type') === 'Email content')>Email Content</option>
                                    <option value="Impersonation" @selected(old('indicator_type') === 'Impersonation')>Impersonation</option>
                                </select>
                                @error('indicator_type')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="severity" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Severity <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="severity"
                                    name="severity"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                >
                                    <option value="">Select severity</option>
                                    <option value="High" @selected(old('severity') === 'High')>High</option>
                                    <option value="Medium" @selected(old('severity') === 'Medium')>Medium</option>
                                    <option value="Low" @selected(old('severity') === 'Low')>Low</option>
                                </select>
                                @error('severity')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Indicator -->
                        <div>
                            <label for="indicator" class="block text-sm font-semibold text-gray-700 mb-2">
                                Indicator <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="indicator"
                                name="indicator"
                                rows="4"
                                placeholder="Enter the indicator or keywords. Separate multiple indicators with commas."
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >{{ old('indicator') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">
                                You can enter multiple indicators separated by commas.
                            </p>
                            @error('indicator')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
                        <a
                            href="{{ route('detection-rules.index') }}"
                            class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition"
                        >
                            Create Rule
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
