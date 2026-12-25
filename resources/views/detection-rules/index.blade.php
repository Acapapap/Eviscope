<x-app-layout>
    <div class="space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Detection Rules
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Rules applied during rule-based analysis of phishing and impersonation evidence.
                </p>
            </div>

            <a href="{{ route('detection-rules.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold transition">
                + Create Rule
            </a>

        </div>

        {{-- Success Notification --}}
        @if (session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-green-700">
            <span class="font-semibold">Success:</span>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Error Notification --}}
        @if (session('error'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-red-700">
            <span class="font-semibold">Error:</span>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-sm text-gray-500">Total Rules</p>
                <h2 class="text-3xl font-bold text-gray-800 mt-2">
                    {{ $totalRules }}
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    All detection rules
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-sm text-gray-500">Enabled Rules</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $enabledRules }}
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    Currently active
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-sm text-gray-500">Disabled Rules</p>
                <h2 class="text-3xl font-bold text-gray-500 mt-2">
                    {{ $disabledRules }}
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    Currently inactive
                </p>
            </div>

        </div>

        {{-- Detection Rules Table --}}
        <div class="bg-white border border-slate-200 rounded-xl">

            {{-- Table Header and Filters --}}
            <div class="p-5 border-b border-slate-200">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">
                            All Detection Rules
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $rules->total() }} detection rules found
                        </p>
                    </div>
                </div>

                <form method="GET" action="{{ route('detection-rules.index') }}"
                    class="flex flex-col lg:flex-row gap-3">

                    {{-- Search --}}
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search rule name..."
                        class="w-full lg:flex-1 border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500">

                    {{-- Indicator Type --}}
                    <select name="type"
                        class="w-full lg:w-44 border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <option value="">All Types</option>
                        <option value="URL" {{ request('type') == 'URL' ? 'selected' : '' }}>URL</option>
                        <option value="Domain" {{ request('type') == 'Domain' ? 'selected' : '' }}>Domain</option>
                        <option value="Email content" {{ request('type') == 'Email content' ? 'selected' : '' }}>Email Content</option>
                        <option value="Impersonation" {{ request('type') == 'Impersonation' ? 'selected' : '' }}>Impersonation</option>

                    </select>

                    {{-- Severity --}}
                    <select name="severity"
                        class="w-full lg:w-36 border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <option value="">All Severity</option>
                        <option value="High" {{ request('severity') == 'High' ? 'selected' : '' }}>High</option>
                        <option value="Medium" {{ request('severity') == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Low" {{ request('severity') == 'Low' ? 'selected' : '' }}>Low</option>

                    </select>

                    {{-- Status --}}
                    <select name="status"
                        class="w-full lg:w-36 border-gray-300 rounded-lg text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <option value="">All Status</option>
                        <option value="enabled" {{ request('status') == 'enabled' ? 'selected' : '' }}>Enabled</option>
                        <option value="disabled" {{ request('status') == 'disabled' ? 'selected' : '' }}>Disabled</option>

                    </select>

                    <button type="submit"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                        Search
                    </button>

                    <a href="{{ route('detection-rules.index') }}"
                        class="px-5 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-600 text-sm font-medium rounded-lg text-center transition">
                        Reset
                    </a>

                </form>
            </div>

            {{-- Rules Table --}}
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Rule
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Description
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Type
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Severity
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Status
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Created By
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">

                        @forelse ($rules as $rule)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Rule Name --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $rule->rule_name }}
                                </p>
                            </td>

                            {{-- Description --}}
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600 max-w-xs">
                                    {{ $rule->description ?? 'No description provided.' }}
                                </p>
                            </td>

                            {{-- Indicator Type --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-700">
                                    {{ $rule->indicator_type }}
                                </span>
                            </td>

                            {{-- Severity --}}
                            <td class="px-6 py-4 whitespace-nowrap">

                                @if ($rule->severity === 'High')
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                    High
                                </span>
                                @elseif ($rule->severity === 'Medium')
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                                    Medium
                                </span>
                                @else
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                    Low
                                </span>
                                @endif

                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 whitespace-nowrap">

                                @if ($rule->rule_status === 'enabled')
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                    Enabled
                                </span>
                                @else
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                                    Disabled
                                </span>
                                @endif

                            </td>

                            {{-- Created By --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-gray-700">
                                    {{ $rule->user->username ?? $rule->user->name ?? 'Unknown' }}
                                </p>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">

                                    <a href="{{ route('detection-rules.edit', $rule->id) }}"
                                        class="px-3 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700 ">
                                        Edit
                                    </a>

                                    <form method="POST"
                                        action="{{ route('detection-rules.toggleStatus', $rule) }}"
                                        onsubmit="return confirm('Are you sure you want to {{ $rule->rule_status === 'enabled' ? 'disable' : 'enable' }} this rule?')">

                                        @csrf
                                        @method('PATCH')

                                        @if ($rule->rule_status === 'enabled')
                                        <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                                            Disable
                                        </button>
                                        @else
                                        <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium rounded-lg bg-green-50 text-green-600 hover:bg-green-100 transition">
                                            Enable
                                        </button>
                                        @endif
                                    </form>

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <p class="text-gray-700 font-medium">
                                    No detection rules found.
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    Try adjusting your search or filter criteria.
                                </p>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Custom Pagination --}}
            @if ($rules->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-white flex items-center justify-between">

                {{-- Results Information --}}
                <p class="text-sm text-slate-500">
                    Showing {{ $rules->firstItem() }}
                    to {{ $rules->lastItem() }}
                    of {{ $rules->total() }} results
                </p>

                {{-- Pagination Buttons --}}
                <div class="flex items-center gap-1">

                    {{-- Previous --}}
                    @if ($rules->onFirstPage())
                    <span class="px-3 py-2 border border-slate-200 rounded-lg text-slate-300 bg-white cursor-not-allowed">
                        &lsaquo;
                    </span>
                    @else
                    <a href="{{ $rules->previousPageUrl() }}"
                        class="px-3 py-2 border border-slate-200 rounded-lg text-slate-600 bg-white hover:bg-slate-50">
                        &lsaquo;
                    </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($rules->getUrlRange(1, $rules->lastPage()) as $page => $url)
                    @if ($page == $rules->currentPage())
                    <span class="px-4 py-2 border border-indigo-600 rounded-lg bg-indigo-600 text-white text-sm font-medium">
                        {{ $page }}
                    </span>
                    @else
                    <a href="{{ $url }}"
                        class="px-4 py-2 border border-slate-200 rounded-lg bg-white text-slate-600 text-sm hover:bg-slate-50">
                        {{ $page }}
                    </a>
                    @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($rules->hasMorePages())
                    <a href="{{ $rules->nextPageUrl() }}"
                        class="px-3 py-2 border border-slate-200 rounded-lg text-slate-600 bg-white hover:bg-slate-50">
                        &rsaquo;
                    </a>
                    @else
                    <span class="px-3 py-2 border border-slate-200 rounded-lg text-slate-300 bg-white cursor-not-allowed">
                        &rsaquo;
                    </span>
                    @endif

                </div>
            </div>
            @endif

        </div>

    </div>
</x-app-layout>