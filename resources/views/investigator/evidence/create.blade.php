<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('investigator.evidence.index') }}" class="hover:text-indigo-600">
                    Evidence Management
                </a>
                <span>/</span>
                <a href="{{ route('investigator.evidence.case', $case->id) }}" class="hover:text-indigo-600">
                    {{ $case->case_code }}
                </a>
                <span>/</span>
                <span>Upload Evidence</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-slate-900">Upload Digital Evidence</h1>
            <p class="mt-1 text-sm text-slate-500">
                Upload and register digital evidence for an investigation case.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Please correct the following errors:</p>
            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Upload Form --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

            <form method="POST"
                action="{{ route('investigator.evidence.store', ['case' => $case->id]) }}"
                enctype="multipart/form-data">

                @csrf

                {{-- Automatically assign selected case --}}
                <input type="hidden"
                    name="investigation_case_id"
                    value="{{ $case->id }}">

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- Related Case --}}
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Related Investigation Case
                        </label>

                        <div class="rounded-lg border border-slate-300 bg-slate-50 px-4 py-3">
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $case->case_code }}
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $case->case_title }}
                            </p>
                        </div>
                    </div>

                    {{-- Evidence Name --}}
                    <div>
                        <label for="evidence_name" class="mb-2 block text-sm font-medium text-slate-700">
                            Evidence Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                            id="evidence_name"
                            name="evidence_name"
                            value="{{ old('evidence_name') }}"
                            placeholder="Enter evidence name"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Evidence Category --}}
                    <div>
                        <label for="evidence_category" class="mb-2 block text-sm font-medium text-slate-700">
                            Evidence Category <span class="text-red-500">*</span>
                        </label>

                        <select id="evidence_category"
                            name="evidence_category"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">Select category</option>
                            <option value="Email" {{ old('evidence_category') == 'Email' ? 'selected' : '' }}>Email</option>
                            <option value="Image" {{ old('evidence_category') == 'Image' ? 'selected' : '' }}>Image</option>
                            <option value="Video" {{ old('evidence_category') == 'Video' ? 'selected' : '' }}>Video</option>
                            <option value="Document" {{ old('evidence_category') == 'Document' ? 'selected' : '' }}>Document</option>
                            <option value="Other" {{ old('evidence_category') == 'Other' ? 'selected' : '' }}>Other</option>

                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                            Evidence Description
                        </label>

                        <textarea id="description"
                            name="description"
                            rows="4"
                            placeholder="Describe the evidence and its relevance to the investigation..."
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                    </div>

                    {{-- Evidence File --}}
                    <div class="md:col-span-2">
                        <label for="evidence_file" class="mb-2 block text-sm font-medium text-slate-700">
                            Upload Evidence File <span class="text-red-500">*</span>
                        </label>

                        <input type="file"
                            id="evidence_file"
                            name="evidence_file"
                            required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm">

                        <p class="mt-2 text-xs text-slate-500">
                            Select the original evidence file you want to preserve and analyse.
                        </p>
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="mt-8 flex justify-end gap-3 border-t border-slate-200 pt-6">

                    <a href="{{ route('investigator.evidence.case', $case->id) }}"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Upload Evidence
                    </button>

                </div>

            </form>
        </div>

    </div>
</x-investigator-layout>
