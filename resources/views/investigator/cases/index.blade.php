<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Case Management</h1>
                <p class="mt-1 text-sm text-slate-500">
                    View and manage your investigation cases.
                </p>
            </div>

            <a href="{{ route('investigator.cases.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                + New Case
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
        @endif


        {{-- Search and Filters --}}
        <div class="bg-white border border-slate-200 rounded-xl">
            <div class="p-5">
                <form method="GET"
                    action="{{ route('investigator.cases.index') }}"
                    class="flex flex-col xl:flex-row xl:items-end gap-4">

                    {{-- Search --}}
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-medium text-slate-700 mb-2">
                            Search Cases
                        </label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search case ID or title..."
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Category --}}
                    <div class="w-full xl:w-48">
                        <label for="scam_type" class="block text-sm font-medium text-slate-700 mb-2">
                            Category
                        </label>
                        <select
                            id="scam_type"
                            name="scam_type"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Categories</option>
                            <option value="Phishing" {{ request('scam_type') == 'Phishing' ? 'selected' : '' }}>
                                Phishing
                            </option>
                            <option value="AI Impersonation" {{ request('scam_type') == 'AI Impersonation' ? 'selected' : '' }}>
                                AI Impersonation
                            </option>
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="w-full xl:w-44">
                        <label for="case_status" class="block text-sm font-medium text-slate-700 mb-2">
                            Status
                        </label>
                        <select
                            id="case_status"
                            name="case_status"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Status</option>
                            <option value="Open" {{ request('case_status') == 'Open' ? 'selected' : '' }}>
                                Open
                            </option>
                            <option value="In Review" {{ request('case_status') == 'In Review' ? 'selected' : '' }}>
                                In Review
                            </option>
                            <option value="Closed" {{ request('case_status') == 'Closed' ? 'selected' : '' }}>
                                Closed
                            </option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-2">
                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 transition">
                            Search
                        </button>

                        <a
                            href="{{ route('investigator.cases.index') }}"
                            class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                            Reset
                        </a>
                    </div>

                </form>
            </div>
        </div>


        {{-- Cases Table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-800">Investigation Cases</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Total: {{ $cases->total() }} cases
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Case ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Case Title</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($cases as $case)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-indigo-600">
                                {{ $case->case_code }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-800">
                                {{ $case->case_title }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                {{ $case->scam_type }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                {{ $case->case_date->format('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($case->case_status === 'Open')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Open</span>
                                @elseif ($case->case_status === 'In Review')
                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">In Review</span>
                                @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">Closed</span>
                                @endif
                            </td>

                                                        {{-- Action --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <a href="{{ route('investigator.cases.show', $case->id) }}"
                                    class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                    View Details
                                </a>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                No investigation cases found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($cases->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $cases->links() }}
            </div>
            @endif
        </div>

    </div>
</x-investigator-layout>