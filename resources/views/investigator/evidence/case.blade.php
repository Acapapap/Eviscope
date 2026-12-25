<x-investigator-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        Case Evidence
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Manage digital evidence for this investigation case.
                    </p>
                </div>

                <a href="{{ route('investigator.evidence.index') }}"
                    class="mt-4 sm:mt-0 text-sm text-slate-600 hover:text-slate-900">
                    ← Back to Evidence Management
                </a>
            </div>

            {{-- Case Information --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-3 bg-indigo-50 rounded-lg">
                        <svg class="w-6 h-6 text-indigo-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 7h5l2 2h11v10H3z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-slate-800">
                            {{ $case->case_code }}
                        </h3>
                        <p class="text-sm text-slate-500">
                            {{ $case->case_title }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-slate-500">Category</p>
                        <p class="font-medium text-slate-800">
                            {{ $case->scam_type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Case Date</p>
                        <p class="font-medium text-slate-800">
                            {{ $case->case_date->format('d M Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Evidence Files</p>
                        <p class="font-medium text-slate-800">
                            {{ $evidence->total() }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Evidence List --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-6 border-b border-slate-200">
                <div>
                    <h3 class="font-semibold text-slate-800">
                        Digital Evidence
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Evidence uploaded for this case.
                    </p>
                </div>

                @if ($case->case_status !== 'Closed')
                <a href="{{ route('investigator.evidence.create', ['case' => $case->id]) }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                    + Upload Evidence
                </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                Evidence Name
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                Category
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                File Type
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                File Size
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                Uploaded At
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                Verification Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        @forelse ($evidence as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-sm font-medium text-slate-800">
                                {{ $item->evidence_name }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $item->evidence_category }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600 uppercase">
                                {{ $item->file_type }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ number_format($item->file_size / 1024, 2) }} KB
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $item->uploaded_at?->format('d M Y, h:i A') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @php
                                $latestVerification = $item->verifications->first();
                                @endphp

                                @if ($latestVerification)
                                @if ($latestVerification->verification_result === 'Verified')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                    Verified
                                </span>
                                @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                    Mismatch
                                </span>
                                @endif
                                @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
                                    Not Verified
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <div class="flex flex-col gap-2">

                                    {{-- Verify Integrity --}}
                                    <a href="{{ route('investigator.evidence.verify-integrity.show', ['evidence' => $item->id]) }}"
                                        class="inline-flex items-center px-3 py-2 bg-blue-50 text-blue-700 font-medium rounded-lg hover:bg-blue-100 transition">
                                        Verify Integrity
                                    </a>

                                    {{-- View Metadata --}}
                                    <a href="{{ route('investigator.evidence.metadata', ['evidence' => $item->id]) }}"
                                        class="inline-flex items-center px-3 py-2 bg-blue-50 text-blue-700 font-medium rounded-lg hover:bg-blue-100 transition">
                                        View Metadata
                                    </a>

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="text-slate-500 font-medium">
                                    No evidence uploaded yet.
                                </p>
                                <p class="text-sm text-slate-400 mt-1">
                                    Evidence uploaded for this case will appear here.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $evidence->links() }}
            </div>
        </div>

    </div>
    </div>
</x-investigator-layout>