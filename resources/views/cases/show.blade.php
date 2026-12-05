
<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <a href="{{ route('cases.index') }}"
                       class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                        &larr; Back to Case Monitoring
                    </a>

                    <h1 class="text-2xl font-bold text-gray-800 mt-2">
                        Case Details
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        View investigation case information and related records.
                    </p>
                </div>

                <span class="px-4 py-2 rounded-lg text-sm font-semibold
                    {{ $case->case_status === 'Open' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $case->case_status === 'In Review' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $case->case_status === 'Closed' ? 'bg-green-100 text-green-700' : '' }}">
                    {{ $case->case_status }}
                </span>
            </div>

            {{-- Case Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-5">
                    General Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Case ID</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $case->case_code ?? 'CASE-' . $case->id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Case Title</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $case->case_title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Scam Category</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $case->scam_type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Assigned Investigator</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $case->user->username ?? $case->user->name ?? 'Unassigned' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Case Date</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $case->case_date?->format('d M Y') ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Last Updated</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $case->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Description</p>
                        <p class="text-gray-700 mt-1 leading-relaxed">
                            {{ $case->description ?: 'No description provided.' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Reported By</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $case->reported_by ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Digital Evidence --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Digital Evidence
                    </h2>

                    <span class="text-sm text-gray-500">
                        {{ $case->evidence->count() }} Evidence Records
                    </span>
                </div>

                @forelse ($case->evidence as $evidence)
                    <div class="border border-gray-200 rounded-lg p-4 mb-3 last:mb-0">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    {{ $evidence->evidence_name }}
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $evidence->evidence_category ?? 'Uncategorized' }}
                                </p>
                            </div>

                            <span class="text-sm text-gray-500">
                                {{ $evidence->uploaded_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 mt-3">
                            {{ $evidence->description ?: 'No description provided.' }}
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-4 text-sm">
                            <div>
                                <span class="text-gray-500">File Type:</span>
                                <span class="text-gray-800 font-medium">
                                    {{ $evidence->file_type ?? 'N/A' }}
                                </span>
                            </div>

                            <div>
                                <span class="text-gray-500">File Size:</span>
                                <span class="text-gray-800 font-medium">
                                    {{ $evidence->file_size ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="md:col-span-2">
                                <span class="text-gray-500">Original Hash:</span>
                                <p class="text-gray-800 break-all mt-1">
                                    {{ $evidence->original_hash ?? 'Not available' }}
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <span class="text-gray-500">Uploaded By:</span>
                                <span class="text-gray-800 font-medium">
                                    {{ $evidence->user->username ?? $evidence->user->name ?? 'Unknown' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">
                        No digital evidence has been uploaded for this case.
                    </p>
                @endforelse
            </div>

            {{-- Investigation Findings --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-5">
                    Investigation Findings
                </h2>

                @forelse ($case->findings as $finding)
                    <div class="border-l-4 border-indigo-500 bg-gray-50 rounded-r-lg p-4 mb-3 last:mb-0">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                            <h3 class="font-semibold text-gray-800">
                                {{ $finding->finding_title }}
                            </h3>

                            <span class="text-sm text-gray-500">
                                {{ $finding->recorded_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                            {{ $finding->finding_description }}
                        </p>

                        @if ($finding->digital_evidence_id)
                            <p class="text-xs text-gray-500 mt-3">
                                Related Evidence ID: {{ $finding->digital_evidence_id }}
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">
                        No investigation findings recorded.
                    </p>
                @endforelse
            </div>

            {{-- Investigation Reports --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-5">
                    Investigation Reports
                </h2>

                @forelse ($case->reports as $report)
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border border-gray-200 rounded-lg p-4 mb-3 last:mb-0">
                        <div>
                            <h3 class="font-semibold text-gray-800">
                                {{ $report->report_name }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Generated:
                                {{ $report->generated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </p>
                        </div>

                        <span class="text-sm text-gray-500">
                            Report ID: {{ $report->id }}
                        </span>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">
                        No investigation reports generated.
                    </p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
