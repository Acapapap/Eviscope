<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('investigator.cases.index') }}" class="hover:text-indigo-600">
                    Case Management
                </a>
                <span>/</span>
                <a href="{{ route('investigator.cases.show', $case->id) }}" class="hover:text-indigo-600">
                    Case Details
                </a>
                <span>/</span>
                <span>Edit Case</span>
            </div>

            <h1 class="mt-2 text-2xl font-bold text-slate-900">Edit Case</h1>
            <p class="mt-1 text-sm text-slate-500">
                Update the information for {{ $case->case_code }}.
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

        {{-- Edit Form --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

            <form method="POST" action="{{ route('investigator.cases.update', $case->id) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- Case ID --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Case ID
                        </label>
                        <input type="text"
                            value="{{ $case->case_code }}"
                            disabled
                            class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-500">
                    </div>

                    {{-- Case Title --}}
                    <div>
                        <label for="case_title" class="mb-2 block text-sm font-medium text-slate-700">
                            Case Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            id="case_title"
                            name="case_title"
                            value="{{ old('case_title', $case->case_title) }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Scam Category --}}
                    <div>
                        <label for="scam_type" class="mb-2 block text-sm font-medium text-slate-700">
                            Scam Category <span class="text-red-500">*</span>
                        </label>
                        <select id="scam_type" name="scam_type" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="Phishing" {{ old('scam_type', $case->scam_type) == 'Phishing' ? 'selected' : '' }}>
                                Phishing
                            </option>
                            <option value="AI Impersonation" {{ old('scam_type', $case->scam_type) == 'AI Impersonation' ? 'selected' : '' }}>
                                AI Impersonation
                            </option>
                        </select>
                    </div>

                    {{-- Case Date --}}
                    <div>
                        <label for="case_date" class="mb-2 block text-sm font-medium text-slate-700">
                            Case Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                            id="case_date"
                            name="case_date"
                            value="{{ old('case_date', $case->case_date->format('Y-m-d')) }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Reported By --}}
                    <div class="md:col-span-2">
                        <label for="reported_by" class="mb-2 block text-sm font-medium text-slate-700">
                            Reported By
                        </label>
                        <input type="text"
                            id="reported_by"
                            name="reported_by"
                            value="{{ old('reported_by', $case->reported_by) }}"
                            placeholder="Enter reporter's name"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                            Case Description <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description"
                            name="description"
                            rows="5"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $case->description) }}</textarea>
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="mt-8 flex justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('investigator.cases.show', $case->id) }}"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                        Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-investigator-layout>
