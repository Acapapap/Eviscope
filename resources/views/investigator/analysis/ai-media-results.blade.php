<x-investigator-layout>
    <div class="space-y-6">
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
                / AI Analysis Results
            </div>

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        AI-Based Media Analysis
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Evidence: {{ $evidence->evidence_name }}
                        · {{ strtoupper($evidence->file_type) }}
                    </p>
                </div>
            </div>

            @php
            $isInconclusive = str_starts_with(
            $analysisResult->result,
            'Inconclusive:'
            );

            preg_match(
            '/Fake Probability: ([0-9.]+)%/',
            $analysisResult->result,
            $fakeMatch
            );

            preg_match(
            '/Real Probability: ([0-9.]+)%/',
            $analysisResult->result,
            $realMatch
            );

            $fakeProbability = isset($fakeMatch[1])
            ? (float) $fakeMatch[1]
            : null;

            $realProbability = isset($realMatch[1])
            ? (float) $realMatch[1]
            : null;

            $prediction = $fakeProbability !== null && $realProbability !== null
            ? ($fakeProbability > $realProbability ? 'Potential Fake' : 'Potential Real')
            : 'Unavailable';
            @endphp


            {{-- Main Two-Column Layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">

                {{-- LEFT COLUMN: Media Preview and Evidence Information --}}
                <div class="flex flex-col gap-4">

                    {{-- Media Preview --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <h3 class="text-base font-semibold text-slate-800 mb-4">
                            Media Preview
                        </h3>

                        <div
                            class="bg-slate-100 rounded-lg overflow-hidden flex items-center justify-center"
                            style="height: 400px;">

                            @if ($evidence->evidence_category === 'Image')
                            <img
                                src="{{ route('investigator.analysis.ai-media.preview', $evidence->id) }}"
                                alt="Original evidence preview"
                                style="width: 100%; height: 100%; object-fit: contain;">

                            @elseif ($evidence->evidence_category === 'Video')
                            <video
                                controls
                                preload="metadata"
                                style="width: 100%; height: 100%; object-fit: contain;">
                                <source
                                    src="{{ route('investigator.analysis.ai-media.preview', $evidence->id) }}"
                                    type="{{ strtolower($evidence->file_type) === 'mov' ? 'video/quicktime' : 'video/mp4' }}">
                                Your browser does not support video playback.
                            </video>
                            @endif

                        </div>

                        <p class="text-xs text-slate-500 mt-3">
                            Original digital evidence · Read-only preview
                        </p>
                    </div>

                    {{-- Evidence Information --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-5 flex-1">
                        <h3 class="text-base font-semibold text-slate-800 mb-5">
                            Evidence Information
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-5">

                            <div>
                                <p class="text-xs text-slate-500">Evidence Name</p>
                                <p class="text-sm font-medium text-slate-800 mt-1 break-words">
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
                                <p class="text-xs text-slate-500">File Format</p>
                                <p class="text-sm font-medium text-slate-800 mt-1 uppercase">
                                    {{ $evidence->file_type }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">File Size</p>
                                <p class="text-sm font-medium text-slate-800 mt-1">
                                    {{ number_format($evidence->file_size / 1048576, 2) }} MB
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Uploaded Date</p>
                                <p class="text-sm font-medium text-slate-800 mt-1">
                                    {{ $evidence->uploaded_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Integrity Status</p>
                                <span class="inline-flex mt-1 px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                    Verified
                                </span>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Analysis Date</p>
                                <p class="text-sm font-medium text-slate-800 mt-1">
                                    {{ $analysisResult->analysis_date->format('d M Y, h:i A') }}
                                </p>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN: AI Analysis Results --}}
                <div class="bg-white border border-slate-200 rounded-xl p-6 flex flex-col">

                    <h3 class="text-base font-semibold text-slate-800 mb-6">
                        AI Analysis Result
                    </h3>

                    @if ($isInconclusive)

                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-5">
                        <h4 class="font-semibold text-amber-800">
                            Inconclusive Result
                        </h4>
                        <p class="text-sm text-amber-700 mt-2">
                            {{ $analysisResult->result }}
                        </p>
                    </div>

                    @elseif ($fakeProbability !== null && $realProbability !== null)

                    {{-- Prediction Summary --}}
                    <div class="mb-7">
                        <div class="flex flex-wrap items-center gap-3">

                            <p class="text-3xl font-bold
                        {{ $prediction === 'Potential Fake' ? 'text-red-600' : 'text-green-600' }}">
                                {{ $prediction }}
                            </p>

                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $prediction === 'Potential Fake'
                            ? 'bg-red-100 text-red-700'
                            : 'bg-green-100 text-green-700' }}">
                                {{ $prediction === 'Potential Fake'
                            ? 'Higher fake probability'
                            : 'Higher real probability' }}
                            </span>

                        </div>
                    </div>

                    {{-- Fake Probability --}}
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-slate-700">
                                Fake Probability
                            </span>
                            <span class="text-sm font-bold text-red-600">
                                {{ number_format($fakeProbability, 2) }}%
                            </span>
                        </div>

                        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden">
                            <div
                                class="h-full bg-red-600 rounded-full"
                                style="width: {{ min(100, max(0, $fakeProbability)) }}%">
                            </div>
                        </div>
                    </div>

                    {{-- Real Probability --}}
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-slate-700">
                                Real Probability
                            </span>
                            <span class="text-sm font-bold text-green-600">
                                {{ number_format($realProbability, 2) }}%
                            </span>
                        </div>

                        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden">
                            <div
                                class="h-full bg-green-500 rounded-full"
                                style="width: {{ min(100, max(0, $realProbability)) }}%">
                            </div>
                        </div>
                    </div>

                    {{-- Prediction Values --}}
                    <div class="grid grid-cols-2 gap-4 mt-3">

                        <div class="rounded-lg bg-red-50 border border-red-100 p-4">
                            <p class="text-xs text-red-600">Fake Probability</p>
                            <p class="text-2xl font-bold text-red-700 mt-2">
                                {{ number_format($fakeProbability, 2) }}%
                            </p>
                        </div>

                        <div class="rounded-lg bg-green-50 border border-green-100 p-4">
                            <p class="text-xs text-green-600">Real Probability</p>
                            <p class="text-2xl font-bold text-green-700 mt-2">
                                {{ number_format($realProbability, 2) }}%
                            </p>
                        </div>

                    </div>

                    @else

                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm text-slate-600">
                            Prediction information is unavailable.
                        </p>
                    </div>

                    @endif

                    {{-- Flexible Space --}}
                    <div class="flex-1"></div>

                    {{-- Model Information --}}
                    <div class="border-t border-slate-200 mt-7 pt-5">
                        <p class="text-xs text-slate-500">AI Model</p>
                        <p class="text-sm font-medium text-slate-800 mt-1">
                            DeepGuard MS-EffGCViT-B0
                        </p>

                        <p class="text-xs text-slate-500 mt-4">Analysis Type</p>
                        <p class="text-sm font-medium text-slate-800 mt-1">
                            AI-Based Media Analysis
                        </p>
                    </div>

                    {{-- Interpretation Notice --}}
                    <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 mt-6">
                        <h4 class="text-sm font-semibold text-amber-800">
                            Interpretation Notice
                        </h4>
                        <p class="text-xs text-amber-700 mt-2 leading-relaxed">
                            AI prediction scores are indicative only.
                            They do not provide definitive proof of media authenticity.
                            Review the results together with other forensic findings
                            and manual examination before recording conclusions.
                        </p>
                    </div>

                </div>

            </div>


            {{-- Navigation --}}
            <div class="flex flex-wrap gap-3 mt-8">

                <a href="{{ route('investigator.analysis.methods', $evidence->id) }}"
                    class="inline-flex items-center px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                    Back to Analysis Methods
                </a>

                <a href="{{ route('investigator.analysis.case', $evidence->investigation_case_id) }}"
                    class="inline-flex items-center px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                    Back to Case Evidence
                </a>

            </div>

        </div>
    </div>
</x-investigator-layout>