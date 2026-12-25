<x-investigator-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
            @endif
            <div class="text-sm text-slate-500 mb-6">
                <a href="{{ route('investigator.analysis.index') }}"
                    class="hover:text-indigo-600">Analysis</a>
                /
                <a href="{{ route('investigator.analysis.case', $evidence->investigation_case_id) }}"
                    class="hover:text-indigo-600">
                    {{ $evidence->case->case_code }}
                </a>
                / Rule-Based Analysis Results
            </div>

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        Rule-Based Analysis Results
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Review the original email and suspicious indicators identified by the detection rules.
                    </p>
                </div>
            </div>

            {{-- Evidence Information --}}
            <div class="bg-white border border-slate-200 rounded-xl p-5 mb-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-slate-500">Evidence Name</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">
                            {{ $evidence->evidence_name }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Case Code</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">
                            {{ $evidence->case->case_code }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Integrity Status</p>
                        <span class="inline-flex mt-1 px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                            Verified
                        </span>
                    </div>
                </div>
            </div>

            {{-- Summary Cards --}}
            @php
            $matchedRules = $analysisResult->rules;
            $matchedCount = $matchedRules->count();

            $overallRisk = $matchedRules->contains('severity', 'High')
            ? 'High'
            : ($matchedRules->contains('severity', 'Medium')
            ? 'Medium'
            : ($matchedRules->contains('severity', 'Low')
            ? 'Low'
            : 'No Match'));
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <p class="text-sm text-slate-500">Detection Rules Matched</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $matchedCount }}
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <p class="text-sm text-slate-500">Indicators Matched</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $matchedRules->sum(fn ($rule) => count(array_filter(explode(',', $rule->pivot->matched_indicator ?? '')))) }}
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <p class="text-sm text-slate-500">Overall Severity</p>
                    <div class="mt-2">
                        @if ($overallRisk === 'High')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                            High
                        </span>
                        @elseif ($overallRisk === 'Medium')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-amber-100 text-amber-700">
                            Medium
                        </span>
                        @elseif ($overallRisk === 'Low')
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">
                            Low
                        </span>
                        @else
                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-slate-100 text-slate-600">
                            No Match
                        </span>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Main Analysis Content --}}
            <div class="grid grid-cols-1 lg:grid-cols-10 gap-6">

                {{-- Original Email: 60% --}}
                <div class="lg:col-span-6 bg-white border border-slate-200 rounded-xl overflow-hidden">

                    <div class="px-6 py-4 border-b border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800">
                            Original Email Preview
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Read-only view of the original email evidence.
                        </p>
                    </div>

                    <div class="p-6 space-y-5">

                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase">From</p>
                            <p class="text-sm text-slate-800 mt-1 break-words">
                                {{ $email['sender_name'] }}
                                @if ($email['sender_email'])
                                &lt;{{ $email['sender_email'] }}&gt;
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase">To</p>
                            <p class="text-sm text-slate-800 mt-1 break-words">
                                {{ $email['recipient'] ?? 'Not available' }}
                            </p>
                        </div>

                        @if ($email['cc'])
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase">CC</p>
                            <p class="text-sm text-slate-800 mt-1">
                                {{ $email['cc'] }}
                            </p>
                        </div>
                        @endif

                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase">Subject</p>
                            <p class="text-base font-semibold text-slate-800 mt-1">
                                {{ $email['subject'] ?? 'No subject' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase">Date</p>
                            <p class="text-sm text-slate-800 mt-1">
                                {{ $email['date'] ?? 'Not available' }}
                            </p>
                        </div>

                        <div class="border-t border-slate-200 pt-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase mb-3">
                                Email Body
                            </p>

                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-5 text-sm text-slate-700 leading-7 whitespace-pre-wrap break-words max-h-[650px] overflow-y-auto">{{ $email['text_body'] ?: strip_tags($email['html_body']) }}</div>
                        </div>

                        @if (count($email['urls']) > 0)
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase mb-2">
                                Extracted URLs
                            </p>

                            @foreach ($email['urls'] as $url)
                            <p class="text-sm text-blue-600 break-all mb-1">
                                {{ $url }}
                            </p>
                            @endforeach
                        </div>
                        @endif

                    </div>
                </div>

                {{-- Matched Indicators: 40% --}}
                <div class="lg:col-span-4 bg-white border border-slate-200 rounded-xl overflow-hidden">

                    <div class="px-5 py-4 border-b border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800">
                            Matched Indicators
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Suspicious indicators identified by configured rules.
                        </p>
                    </div>

                    <div class="p-4 space-y-4">

                        @forelse ($matchedRules as $rule)
                        <div class="border border-slate-200 rounded-lg p-4">

                            <div class="flex items-start justify-between gap-2">
                                <h4 class="text-sm font-semibold text-slate-800">
                                    {{ $rule->rule_name }}
                                </h4>

                                @if ($rule->severity === 'High')
                                <span class="text-xs font-semibold text-red-700 bg-red-100 px-2 py-1 rounded-full">
                                    High
                                </span>
                                @elseif ($rule->severity === 'Medium')
                                <span class="text-xs font-semibold text-amber-700 bg-amber-100 px-2 py-1 rounded-full">
                                    Medium
                                </span>
                                @else
                                <span class="text-xs font-semibold text-blue-700 bg-blue-100 px-2 py-1 rounded-full">
                                    Low
                                </span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-500 mt-2">
                                {{ $rule->indicator_type }}
                            </p>

                            <div class="mt-3">
                                <p class="text-xs font-semibold text-slate-500 mb-2">
                                    Matched Indicator
                                </p>

                                @foreach (explode(',', $rule->pivot->matched_indicator ?? '') as $indicator)
                                <p class="text-xs text-slate-700 bg-slate-50 border border-slate-200 rounded px-2 py-2 mb-2 break-words">
                                    {{ trim($indicator) }}
                                </p>
                                @endforeach
                            </div>

                        </div>
                        @empty
                        <div class="text-center py-8">
                            <p class="text-sm text-slate-500">
                                No configured indicators matched this email.
                            </p>
                        </div>
                        @endforelse

                    </div>
                </div>

            </div>

            {{-- Analysis Information --}}
            <div class="bg-white border border-slate-200 rounded-xl p-5 mt-6">
                <h3 class="text-sm font-semibold text-slate-800 mb-2">
                    Analysis Information
                </h3>

                <p class="text-sm text-slate-600">
                    {{ $analysisResult->result }}
                </p>

                <p class="text-xs text-slate-500 mt-2">
                    Analysis Date:
                    {{ $analysisResult->analysis_date?->format('d M Y, h:i A') }}
                </p>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row justify-between gap-3 mt-8">

                <a href="{{ route('investigator.analysis.case', $evidence->investigation_case_id) }}"
                    class="inline-flex justify-center items-center px-5 py-2.5 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                    ← Back to Analysis
                </a>

                <button type="button" disabled
                    class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg opacity-50 cursor-not-allowed">
                    Record Findings
                </button>

            </div>

        </div>
    </div>
</x-investigator-layout>