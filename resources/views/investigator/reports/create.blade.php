<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Write Investigation Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Prepare the investigation report for the selected case.
            </p>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
        @endif

        {{-- Case Information --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-semibold text-slate-800">
                Case Information
            </h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase text-slate-500">Case ID</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $case->case_code }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-slate-500">Case Title</p>
                    <p class="mt-1 text-sm text-slate-800">
                        {{ $case->case_title }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-slate-500">Category</p>
                    <p class="mt-1 text-sm text-slate-800">
                        {{ $case->scam_type }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-slate-500">Case Status</p>
                    <p class="mt-1 text-sm text-slate-800">
                        {{ $case->case_status }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Report Writing Form --}}
        <form action="{{ route('investigator.reports.store', $case->id) }}"
            method="POST"
            class="space-y-6">

            @csrf

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Investigation Report Details
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Complete the following sections to prepare your report.
                    </p>
                </div>

                {{-- Report Name --}}
                <div>
                    <label for="report_name"
                        class="mb-2 block text-sm font-medium text-slate-700">
                        Report Title
                    </label>

                    <input type="text"
                        id="report_name"
                        name="report_name"
                        value="{{ old('report_name') }}"
                        placeholder="Enter investigation report title"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                    @error('report_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Investigation Summary --}}
                <div>
                    <label for="investigation_summary"
                        class="mb-2 block text-sm font-medium text-slate-700">
                        1. Investigation Summary
                    </label>

                    <textarea id="investigation_summary"
                        name="investigation_summary"
                        rows="4"
                        placeholder="Provide an overview of the investigation..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('investigation_summary') }}</textarea>

                    @error('investigation_summary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Investigation Objective --}}
                <div>
                    <label for="investigation_objective"
                        class="mb-2 block text-sm font-medium text-slate-700">
                        2. Investigation Objective
                    </label>

                    <textarea id="investigation_objective"
                        name="investigation_objective"
                        rows="4"
                        placeholder="Describe the objectives of this investigation..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('investigation_objective') }}</textarea>

                    @error('investigation_objective')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Methodology --}}
                <div>
                    <label for="methodology"
                        class="mb-2 block text-sm font-medium text-slate-700">
                        3. Methodology
                    </label>

                    <textarea id="methodology"
                        name="methodology"
                        rows="4"
                        placeholder="Explain the methods and procedures used during the investigation..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('methodology') }}</textarea>

                    @error('methodology')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Analysis and Discussion --}}
                <div>
                    <label for="analysis_discussion"
                        class="mb-2 block text-sm font-medium text-slate-700">
                        4. Analysis and Discussion
                    </label>

                    <textarea id="analysis_discussion"
                        name="analysis_discussion"
                        rows="5"
                        placeholder="Discuss the analysis results, evidence and findings..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('analysis_discussion') }}</textarea>

                    @error('analysis_discussion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Conclusion --}}
                <div>
                    <label for="conclusion"
                        class="mb-2 block text-sm font-medium text-slate-700">
                        5. Conclusion
                    </label>

                    <textarea id="conclusion"
                        name="conclusion"
                        rows="4"
                        placeholder="Summarise the outcome of the investigation..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('conclusion') }}</textarea>

                    @error('conclusion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Recommendations --}}
                <div>
                    <label for="recommendations"
                        class="mb-2 block text-sm font-medium text-slate-700">
                        6. Recommendations
                    </label>

                    <textarea id="recommendations"
                        name="recommendations"
                        rows="4"
                        placeholder="Provide recommendations based on the investigation..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('recommendations') }}</textarea>

                    @error('recommendations')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">

                    <a href="{{ route('investigator.reports.index') }}"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Save as Draft
                    </button>

                </div>

            </div>
        </form>

        {{-- Existing Reports --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="font-semibold text-slate-800">
                Existing Reports
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Reports previously created for this investigation case.
            </p>

            <div class="mt-4 divide-y divide-slate-100">

                @forelse ($reports as $report)

                <div class="flex flex-col gap-4 py-4 sm:flex-row sm:items-center sm:justify-between">

                    {{-- Report Information --}}
                    <div>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $report->report_name }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Report ID: {{ $report->id }}
                        </p>

                        @if ($report->generated_at)
                        <p class="mt-1 text-xs text-slate-500">
                            Generated:
                            {{ $report->generated_at->format('d M Y, h:i A') }}
                        </p>
                        @endif
                    </div>

                    {{-- Report Status and Actions --}}
                    <div class="flex flex-wrap items-center gap-3">

                        {{-- Status --}}
                        <span class="rounded-full px-3 py-1 text-xs font-medium
                                {{ $report->status === 'Generated'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $report->status }}
                        </span>

                        @if ($report->status === 'Draft')

                        {{-- Edit Draft --}}
                        <a href="{{ route('investigator.reports.edit', $report->id) }}"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                            Edit Draft
                        </a>

                        {{-- Generate PDF --}}
                        <form action="{{ route('investigator.reports.generate', $report->id) }}"
                            method="POST"
                            target="_blank"
                            onsubmit="return confirm('Generate the investigation report PDF?')">

                            @csrf

                            <button type="submit"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                                Generate PDF
                            </button>

                        </form>

                        @elseif ($report->status === 'Generated')

                        {{-- Preview PDF --}}
                        <a href="{{ route('investigator.reports.preview', $report->id) }}"
                            target="_blank"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                            Preview PDF
                        </a>

                        {{-- Download PDF --}}
                        <a href="{{ route('investigator.reports.download', $report->id) }}"
                            class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">
                            Download PDF
                        </a>

                        @endif

                    </div>
                </div>

                @empty

                <p class="py-4 text-sm text-slate-500">
                    No reports have been created for this case.
                </p>

                @endforelse

            </div>
        </div>

    </div>
</x-investigator-layout>

<script>
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            window.location.reload();
        }
    });
</script>