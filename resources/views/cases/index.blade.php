<x-app-layout>

    <div class="space-y-6">

        <!-- Page Heading -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Case Monitoring
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Read-only overview of all investigation cases.
            </p>
        </div>


        <!-- Case Statistics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- Total Cases -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">Total Cases</p>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">
                    {{ $totalCases }}
                </h2>
            </div>

            <!-- Open Cases -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">Open</p>
                <h2 class="text-2xl font-bold text-green-600 mt-1">
                    {{ $openCases }}
                </h2>
            </div>

            <!-- In Review -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">In Review</p>
                <h2 class="text-2xl font-bold text-amber-600 mt-1">
                    {{ $reviewCases }}
                </h2>
            </div>

            <!-- Closed Cases -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">Closed</p>
                <h2 class="text-2xl font-bold text-slate-600 mt-1">
                    {{ $closedCases }}
                </h2>
            </div>

        </div>


        <!-- All Investigation Cases -->
        <div class="bg-white border border-slate-200 rounded-xl">


            <!-- Table Heading and Search Filters -->
            <div class="p-5 border-b border-slate-200">

                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">

                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">
                            All Investigation Cases
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            {{ $cases->total() }} investigation cases found
                        </p>
                    </div>

                    <form method="GET"
                        action="{{ route('cases.index') }}"
                        class="flex flex-col sm:flex-row gap-2">

                        <!-- Search -->
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search case ID or title..."
                            class="w-full sm:w-64 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <!-- Category Filter -->
                        <select
                            name="category"
                            class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Categories</option>

                            <option value="Phishing"
                                {{ request('category') === 'Phishing' ? 'selected' : '' }}>
                                Phishing
                            </option>

                            <option value="AI Impersonation"
                                {{ request('category') === 'AI Impersonation' ? 'selected' : '' }}>
                                AI Impersonation
                            </option>

                        </select>

                        <!-- Status Filter -->
                        <select
                            name="status"
                            class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Status</option>

                            <option value="Open"
                                {{ request('status') === 'Open' ? 'selected' : '' }}>
                                Open
                            </option>

                            <option value="In Review"
                                {{ request('status') === 'In Review' ? 'selected' : '' }}>
                                In Review
                            </option>

                            <option value="Closed"
                                {{ request('status') === 'Closed' ? 'selected' : '' }}>
                                Closed
                            </option>

                        </select>

                        <!-- Search Button -->
                        <button
                            type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg">
                            Search
                        </button>

                        <!-- Reset Button -->
                        <a href="{{ route('cases.index') }}"
                            class="border border-slate-300 text-slate-600 text-sm px-4 py-2 rounded-lg text-center hover:bg-slate-50">
                            Reset
                        </a>

                    </form>

                </div>

            </div>


            <!-- Cases Table -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">
                                Case ID
                            </th>

                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">
                                Title
                            </th>

                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">
                                Investigator
                            </th>

                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">
                                Category
                            </th>

                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase text-center">
                                Evidence
                            </th>

                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">
                                Status
                            </th>

                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">
                                Updated
                            </th>

                            <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase text-center">
                                Actions
                            </th>
                        </tr>
                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse ($cases as $case)

                        <tr class="hover:bg-slate-50">

                            <!-- Case ID -->
                            <td class="px-5 py-4 text-sm font-medium text-slate-900 whitespace-nowrap">
                                {{ $case->case_code ?? 'CASE-' . $case->id }}
                            </td>

                            <!-- Title -->
                            <td class="px-5 py-4 text-sm text-slate-700 whitespace-nowrap">
                                {{ $case->case_title }}
                            </td>

                            <!-- Investigator -->
                            <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                {{ $case->user->username ?? 'Unassigned' }}
                            </td>

                            <!-- Category -->
                            <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                {{ $case->scam_type }}
                            </td>

                            <!-- Evidence Count -->
                            <td class="px-5 py-4 text-sm text-slate-600 text-center">
                                {{ $case->evidence_count }}
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                @if ($case->case_status === 'Open')

                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                    Open
                                </span>

                                @elseif ($case->case_status === 'In Review')

                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-700">
                                    In Review
                                </span>

                                @else

                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-600">
                                    Closed
                                </span>

                                @endif

                            </td>

                            <!-- Updated Date -->
                            <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                {{ $case->updated_at?->format('d M Y') ?? '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-center">
                                <a href="{{route('cases.show', $case) }}"
                                    class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    View
                                </a>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">

                                <p class="text-sm font-medium text-slate-700">
                                    No investigation cases found.
                                </p>

                                <p class="text-xs text-slate-500 mt-1">
                                    Cases created by investigators will appear here.
                                </p>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- Pagination -->
            @if ($cases->hasPages())

            <div class="px-5 py-4 border-t border-slate-200 bg-white flex items-center justify-between">

                <p class="text-sm text-slate-500">
                    Showing {{ $cases->firstItem() }}
                    to {{ $cases->lastItem() }}
                    of {{ $cases->total() }} results
                </p>

                <div class="flex items-center gap-1">

                    @if ($cases->onFirstPage())
                    <span class="px-3 py-2 border border-slate-200 rounded-lg text-slate-300">
                        &lsaquo;
                    </span>
                    @else
                    <a href="{{ $cases->previousPageUrl() }}"
                        class="px-3 py-2 border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50">
                        &lsaquo;
                    </a>
                    @endif

                    @foreach ($cases->getUrlRange(1, $cases->lastPage()) as $page => $url)

                    @if ($page == $cases->currentPage())
                    <span class="px-4 py-2 border border-indigo-600 rounded-lg bg-indigo-600 text-white text-sm">
                        {{ $page }}
                    </span>
                    @else
                    <a href="{{ $url }}"
                        class="px-4 py-2 border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 text-sm">
                        {{ $page }}
                    </a>
                    @endif

                    @endforeach

                    @if ($cases->hasMorePages())
                    <a href="{{ $cases->nextPageUrl() }}"
                        class="px-3 py-2 border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50">
                        &rsaquo;
                    </a>
                    @else
                    <span class="px-3 py-2 border border-slate-200 rounded-lg text-slate-300">
                        &rsaquo;
                    </span>
                    @endif

                </div>

            </div>

            @endif

        </div>

    </div>

</x-app-layout>