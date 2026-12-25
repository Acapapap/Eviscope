<x-investigator-layout>

    <div class="space-y-6">

        <!-- Dashboard Heading -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Investigator Dashboard
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Overview of your investigation activities
                </p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- Open Cases -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">Open Cases</p>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">
                    {{ $openCases ?? 0 }}
                </h2>
            </div>

            <!-- Evidence Files -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">Evidence Files</p>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">
                    {{ $evidenceFiles ?? 0 }}
                </h2>
            </div>

            <!-- Pending Analysis -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">Pending Analysis</p>
                <h2 class="text-2xl font-bold text-orange-500 mt-1">
                    {{ $pendingAnalysis ?? 0 }}
                </h2>
            </div>

            <!-- Reports Generated -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">Reports Generated</p>
                <h2 class="text-2xl font-bold text-slate-900 mt-1">
                    {{ $reportsGenerated ?? 0 }}
                </h2>
            </div>

        </div>

        <!-- Recent Cases -->
        <div class="bg-white border border-slate-200 rounded-xl p-5">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">
                    Recent Investigation Cases
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-6 py-3 text-xs font-medium text-slate-500 uppercase">
                                Case ID
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-slate-500 uppercase">
                                Case Title
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-slate-500 uppercase">
                                Category
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-slate-500 uppercase">
                                Status
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-slate-500 uppercase">
                                Last Updated
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-slate-500 uppercase">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($recentCases as $case)

                        <tr>
                            <td class="px-6 py-4 text-xs font-medium text-slate-800 whitespace-nowrap">
                                {{ $case->case_code }}
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-700">
                                {{ $case->case_title }}
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-600">
                                {{ $case->scam_type }}
                            </td>

                            <td class="px-6 py-4 text-xs">
                                @if($case->case_status === 'Open')
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-medium">
                                    Open
                                </span>
                                @elseif($case->case_status === 'In Review')
                                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-medium">
                                    In Review
                                </span>
                                @else
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-medium">
                                    {{ $case->case_status }}
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $case->updated_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-xs">
                                <a href="{{ route('cases.show', $case->id) }}"
                                    class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    View
                                </a>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                                No investigation cases found.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

    </div>

</x-investigator-layout>