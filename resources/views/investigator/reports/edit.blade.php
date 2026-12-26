<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Edit Investigation Report
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Continue writing and update your investigation report.
            </p>
        </div>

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

        {{-- Edit Report Form --}}
        <form action="{{ route('investigator.reports.update', $report->id) }}"
              method="POST"
              class="space-y-6">

            @csrf
            @method('PUT')

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Investigation Report Details
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Update the information in your saved report.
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
                           value="{{ old('report_name', $report->report_name) }}"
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
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('investigation_summary', $report->investigation_summary) }}</textarea>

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
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('investigation_objective', $report->investigation_objective) }}</textarea>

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
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('methodology', $report->methodology) }}</textarea>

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
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('analysis_discussion', $report->analysis_discussion) }}</textarea>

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
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('conclusion', $report->conclusion) }}</textarea>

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
                              class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('recommendations', $report->recommendations) }}</textarea>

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
                        Update Draft
                    </button>

                </div>

            </div>
        </form>

    </div>
</x-investigator-layout>
