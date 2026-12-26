<x-investigator-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="text-sm text-slate-500 mb-6">
                <a href="{{ route('investigator.analysis.index') }}"
                    class="hover:text-indigo-600">Analysis</a>
                /
                <a href="{{ route('investigator.analysis.case', $evidence->investigation_case_id) }}"
                    class="hover:text-indigo-600">
                    {{ $evidence->case->case_code }}
                </a>
                / Select Analysis Method
            </div>

            {{-- Page Header --}}
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-800">
                    Select Analysis Method
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Evidence integrity has been successfully verified.
                    Select an analysis method to continue.
                </p>
            </div>

            {{-- Evidence Information --}}
            <div class="bg-white border border-slate-200 rounded-xl p-6 mb-8">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">
                    Verified Evidence Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <p class="text-xs text-slate-500">Evidence Name</p>
                        <p class="text-sm font-medium text-slate-800 mt-1">
                            {{ $evidence->evidence_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Case Code</p>
                        <p class="text-sm font-medium text-slate-800 mt-1">
                            {{ $evidence->case->case_code }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Evidence Category</p>
                        <p class="text-sm font-medium text-slate-800 mt-1">
                            {{ $evidence->evidence_category }}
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

            {{-- Analysis Methods --}}
            <div class="mb-5">
                <h3 class="text-lg font-semibold text-slate-800">
                    Available Analysis Methods
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Choose one or both methods to analyse the selected evidence.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Rule-Based Detection --}}
                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-5">
                        <span class="text-xl font-bold">R</span>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800">
                        Rule-Based Detection
                    </h3>

                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Analyse evidence using administrator-configured
                        detection rules to identify suspicious URLs,
                        domains, email content and impersonation indicators.
                    </p>

                    <form
                        action="{{ route('investigator.analysis.rule-based', $evidence->id) }}"
                        method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-white font-semibold hover:bg-indigo-700 transition">
                            Run Rule-Based Detection
                        </button>
                    </form>
                </div>

                {{-- AI-Based Media Analysis --}}
                <div class="bg-white border border-slate-200 rounded-xl p-6">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center mb-5">
                        <span class="text-xl font-bold">AI</span>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800">
                        AI-Based Media Analysis
                    </h3>

                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Analyse image and video evidence using a pretrained
                        AI model to identify potential deepfake or
                        media manipulation indicators.
                    </p>

                    <div class="mt-6">
                        @if (
                        in_array(strtolower($evidence->file_type), ['jpg', 'jpeg', 'png', 'mp4', 'mov']) &&
                        in_array($evidence->evidence_category, ['Image', 'Video'])
                        )
                        <form
                            action="{{ route('investigator.analysis.ai-media', $evidence->id) }}"
                            method="POST">
                            @csrf

                            <button
                                type="submit"
                                class="w-full px-4 py-2.5 bg-purple-600 text-white text-sm font-semibold rounded-lg hover:bg-purple-700 transition">
                                Run AI-Based Media Analysis
                            </button>
                        </form>
                        @else
                        <button type="button" disabled
                            class="w-full px-4 py-2.5 bg-slate-100 text-slate-400 text-sm font-medium rounded-lg cursor-not-allowed">
                            Unsupported Evidence Format
                        </button>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Back Button --}}
            <div class="mt-8">
                <a href="{{ route('investigator.analysis.case', $evidence->investigation_case_id) }}"
                    class="text-sm text-slate-600 hover:text-indigo-600">
                    ← Back to Selected Evidence
                </a>
            </div>

        </div>
    </div>
</x-investigator-layout>