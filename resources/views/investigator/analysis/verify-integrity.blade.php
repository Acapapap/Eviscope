<x-investigator-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="text-sm text-slate-500 mb-6">
                <a href="{{ route('investigator.evidence.index') }}"
                    class="hover:text-indigo-600">Cases</a>
                /
                <a href="{{ route('investigator.evidence.case', $evidence->investigation_case_id) }}"
                    class="hover:text-indigo-600">
                    {{ $evidence->case->case_code }}
                </a>
                / Verify Integrity
            </div>

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        Verify Evidence Integrity
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Evidence: {{ $evidence->evidence_name }}
                        · {{ $evidence->case->case_code }}
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <a href="{{ route('investigator.analysis.case', $evidence->investigation_case_id) }}"
                        class="text-sm text-slate-600 hover:text-slate-900">
                        ← Back to Analysis
                    </a>

                    @if ($latestVerification?->verification_result === 'Verified')

                    <a href="{{ route('investigator.analysis.methods', ['evidence' => $evidence->id]) }}"
                        class="inline-flex items-center px-5 py-2.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                        Continue to Analysis
                    </a>

                    @else

                    <form action="{{ route('investigator.analysis.verify-integrity', $evidence->id) }}"
                        method="POST">
                        @csrf

                        <button type="submit"
                            class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                            Run Verification
                        </button>
                    </form>

                    @endif

                </div>
            </div>

            {{-- Success / Error Messages --}}
            @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-6">
                <div class="flex items-center gap-3">
                    <span class="text-xl">✓</span>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 mb-6">
                <div class="flex items-center gap-3">
                    <span class="text-xl">!</span>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            </div>
            @endif

            {{-- Latest Verification Result --}}
            @if ($latestVerification)
            @if ($latestVerification->verification_result === 'Verified')
            <div class="bg-white border border-slate-200 rounded-xl p-6 mb-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl font-bold">
                        ✓
                    </div>

                    <div>
                        <h3 class="font-bold text-green-800">
                            Hash match – evidence unchanged
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            The current SHA-256 hash matches the hash stored when the file was uploaded.
                        </p>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-white border border-red-200 rounded-xl p-6 mb-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-xl font-bold">
                        !
                    </div>

                    <div>
                        <h3 class="font-bold text-red-800">
                            Hash mismatch – evidence may have changed
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            The current SHA-256 hash does not match the original stored hash. Further analysis must not proceed.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Hash Comparison --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h3 class="text-sm font-semibold text-slate-800 mb-3">
                        Original Hash
                    </h3>

                    <p class="text-xs text-slate-500 mb-2">
                        Stored at upload
                    </p>

                    <p class="text-xs font-mono text-slate-700 break-all">
                        {{ $latestVerification->original_hash }}
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <h3 class="text-sm font-semibold text-slate-800 mb-3">
                        Current Hash
                    </h3>

                    <p class="text-xs text-slate-500 mb-2">
                        Calculated during verification
                    </p>

                    <p class="text-xs font-mono text-slate-700 break-all">
                        {{ $latestVerification->current_hash }}
                    </p>
                </div>

            </div>
            @else
            <div class="bg-white border border-slate-200 rounded-xl p-6 mb-6">
                <p class="text-sm text-slate-500">
                    This evidence has not been verified yet. Click
                    <strong>Run Verification</strong> to perform SHA-256 integrity verification.
                </p>
            </div>
            @endif

            {{-- Verification History --}}
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="font-semibold text-slate-800">
                        Verification History
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Previous integrity verification records.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                    Date
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                    Evidence
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                    Current Hash
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">
                                    Result
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">
                            @forelse ($verifications as $verification)
                            <tr>
                                <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                                    {{ $verification->verified_at?->format('d M Y, H:i') }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ $evidence->evidence_name }}
                                </td>

                                <td class="px-6 py-4 text-xs font-mono text-slate-600">
                                    {{ substr($verification->current_hash, 0, 12) }}...
                                </td>

                                <td class="px-6 py-4">
                                    @if ($verification->verification_result === 'Verified')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        Verified
                                    </span>
                                    @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                        Mismatch
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                    No verification history available.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-investigator-layout>