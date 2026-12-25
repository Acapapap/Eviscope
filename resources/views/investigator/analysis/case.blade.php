<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Select Digital Evidence
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Select evidence from this case to proceed with integrity verification.
                </p>
            </div>

            <a href="{{ route('investigator.analysis.index') }}"
               class="text-sm font-medium text-slate-600 hover:text-indigo-600">
                ← Back to Analysis
            </a>
        </div>

        {{-- Case Information --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-slate-800">
                Investigation Case Information
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <p class="text-xs text-slate-500">Case ID</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $case->case_code }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Case Title</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $case->case_title }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Category</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $case->scam_type }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Case Date</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $case->case_date?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Case Status</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $case->case_status }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Total Evidence</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $evidence->total() }} files
                    </p>
                </div>
            </div>
        </div>

        {{-- Evidence List --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="font-semibold text-slate-800">
                    Digital Evidence
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Select an evidence file to verify its integrity before analysis.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Evidence Name
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Category
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                File Type
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Uploaded At
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Verification Status
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($evidence as $item)
                            @php
                                $latestVerification = $item->verifications->first();
                            @endphp

                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 text-sm font-medium text-slate-800">
                                    {{ $item->evidence_name }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $item->evidence_category }}
                                </td>

                                <td class="px-6 py-4 text-sm uppercase text-slate-600">
                                    {{ $item->file_type }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    {{ $item->uploaded_at?->format('d M Y, h:i A') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($latestVerification?->verification_result === 'Verified')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Verified
                                        </span>
                                    @elseif ($latestVerification?->verification_result === 'Mismatch')
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            Mismatch
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                            Not Verified
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <a href="{{ route('investigator.analysis.verify-integrity.show', ['evidence' => $item->id]) }}"
                                       class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                        Verify Integrity
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <p class="text-sm font-medium text-slate-600">
                                        No digital evidence found.
                                    </p>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Upload evidence to this investigation case before proceeding.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($evidence->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $evidence->links() }}
                </div>
            @endif

        </div>

    </div>
</x-investigator-layout>