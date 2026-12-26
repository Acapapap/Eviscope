<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Report Writing
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Select an investigation case to write and manage its investigation reports.
            </p>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
        @endif

        {{-- Investigation Cases --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-800">
                    Investigation Cases
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Total: {{ $cases->total() }} cases
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Case ID
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Case Title
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Category
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Reports
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Status
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Action
                            </th>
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
                                {{ $case->reports->count() }} reports
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($case->case_status === 'Open')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Open
                                    </span>
                                @elseif ($case->case_status === 'In Review')
                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                        In Review
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                        Closed
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <a href="{{ route('investigator.reports.create', ['case' => $case->id]) }}"
                                    class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                    Write Report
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
