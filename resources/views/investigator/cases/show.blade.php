<x-investigator-layout>
    <div class="space-y-6">

        {{-- Page Heading --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('investigator.cases.index') }}" class="hover:text-indigo-600">
                        Case Management
                    </a>
                    <span>/</span>
                    <span>Case Details</span>
                </div>

                <h1 class="mt-2 text-2xl font-bold text-slate-900">
                    Case Details
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    View investigation case information.
                </p>
            </div>

            <div class="flex items-center gap-3">

                <a href="{{ route('investigator.cases.edit', $case->id) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                    Edit Case
                </a>

                <a href="{{ route('investigator.cases.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Back to Cases
                </a>

            </div>
        </div>

        {{-- Case Information --}}
        @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
        @endif
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Case ID
                    </p>
                    <h2 class="mt-1 text-lg font-bold text-indigo-600">
                        {{ $case->case_code }}
                    </h2>
                </div>

                @if ($case->case_status === 'Open')
                <span class="w-fit rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                    Open
                </span>
                @elseif ($case->case_status === 'In Review')
                <span class="w-fit rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                    In Review
                </span>
                @else
                <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                    Closed
                </span>
                @endif
            </div>

            <div class="p-6">
                <h3 class="text-lg font-semibold text-slate-900">
                    {{ $case->case_title }}
                </h3>


                {{-- Update Case Status --}}
                <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4">

                    <form method="POST"
                        action="{{ route('investigator.cases.updateStatus', $case->id) }}"
                        class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

                        @csrf
                        @method('PATCH')

                        <div class="w-full sm:max-w-xs">
                            <label for="case_status" class="mb-2 block text-sm font-medium text-slate-700">
                                Update Case Status
                            </label>

                            <select id="case_status"
                                name="case_status"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="Open" {{ $case->case_status === 'Open' ? 'selected' : '' }}>
                                    Open
                                </option>

                                <option value="In Review" {{ $case->case_status === 'In Review' ? 'selected' : '' }}>
                                    In Review
                                </option>

                                <option value="Closed" {{ $case->case_status === 'Closed' ? 'selected' : '' }}>
                                    Closed
                                </option>

                            </select>
                        </div>

                        <button type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                            Update Status
                        </button>

                    </form>
                </div>


                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <p class="text-sm font-medium text-slate-500">Scam Category</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $case->scam_type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">Case Date</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $case->case_date->format('d M Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">Reported By</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $case->reported_by ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">Created At</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $case->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 border-t border-slate-200 pt-6">
                    <p class="text-sm font-medium text-slate-500">Case Description</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-700">
                        {{ $case->description }}
                    </p>
                </div>
            </div>
        </div>

    </div>
</x-investigator-layout>