
<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Evidence Management</h1>
            <p class="mt-1 text-sm text-slate-500">
                Select an investigation case to view and manage its digital evidence.
            </p>
        </div>

        {{-- Search and Filters --}}
        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="p-5">
                <form method="GET"
                      action="{{ route('investigator.evidence.index') }}"
                      class="flex flex-col gap-4 xl:flex-row xl:items-end">

                    {{-- Search --}}
                    <div class="flex-1">
                        <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                            Search Cases
                        </label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search Case ID or title..."
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Status --}}
                    <div class="w-full xl:w-48">
                        <label for="case_status" class="mb-2 block text-sm font-medium text-slate-700">
                            Case Status
                        </label>
                        <select
                            id="case_status"
                            name="case_status"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Statuses</option>
                            <option value="Open" {{ request('case_status') == 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Review" {{ request('case_status') == 'In Review' ? 'selected' : '' }}>In Review</option>
                            <option value="Closed" {{ request('case_status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-2">
                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                            Search
                        </button>

                        <a href="{{ route('investigator.evidence.index') }}"
                           class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Reset
                        </a>
                    </div>

                </form>
            </div>
        </div>

        {{-- Investigation Cases Table --}}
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
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Evidence Files</th>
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

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $case->scam_type }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $case->evidence_count }} files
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

                                <td class="whitespace-nowrap px-6 py-4">
                                    <a href="{{ route('investigator.evidence.case', $case->id) }}"
                                       class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                        View Evidence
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
