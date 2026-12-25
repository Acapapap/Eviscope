
<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Create New Case</h1>
            <p class="mt-1 text-sm text-slate-500">
                Enter the details below to register a new investigation case.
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

        {{-- Success Message --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('investigator.cases.store') }}">
                @csrf

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- Case Title --}}
                    <div class="md:col-span-2">
                        <label for="case_title" class="mb-2 block text-sm font-medium text-slate-700">
                            Case Title <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="case_title"
                            name="case_title"
                            value="{{ old('case_title') }}"
                            placeholder="Enter case title"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- Scam Type --}}
                    <div>
                        <label for="scam_type" class="mb-2 block text-sm font-medium text-slate-700">
                            Scam Category <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="scam_type"
                            name="scam_type"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Select category</option>
                            <option value="Phishing" {{ old('scam_type') == 'Phishing' ? 'selected' : '' }}>
                                Phishing
                            </option>
                            <option value="AI Impersonation" {{ old('scam_type') == 'AI Impersonation' ? 'selected' : '' }}>
                                AI Impersonation
                            </option>
                        </select>
                    </div>

                    {{-- Case Date --}}
                    <div>
                        <label for="case_date" class="mb-2 block text-sm font-medium text-slate-700">
                            Case Date <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="date"
                            id="case_date"
                            name="case_date"
                            value="{{ old('case_date') }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- Reported By --}}
                    <div class="md:col-span-2">
                        <label for="reported_by" class="mb-2 block text-sm font-medium text-slate-700">
                            Reported By
                        </label>
                        <input
                            type="text"
                            id="reported_by"
                            name="reported_by"
                            value="{{ old('reported_by') }}"
                            placeholder="Enter reporter's name (optional)"
                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                            Case Description <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Describe the incident and relevant information..."
                            required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('description') }}</textarea>
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200 pt-6">
                    <a
                        href="{{ route('investigator.dashboard') }}"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Create Case
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-investigator-layout>
