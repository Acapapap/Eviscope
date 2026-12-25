<x-investigator-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        Extracted Metadata
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        View metadata extracted from digital evidence.
                    </p>
                </div>

                <a href="{{ route('investigator.evidence.case', ['case' => $evidence->investigation_case_id]) }}"
                    class="mt-4 sm:mt-0 text-sm text-slate-600 hover:text-slate-900">
                    ← Back to Case Evidence
                </a>
            </div>

            {{-- Evidence Information --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    Evidence Information
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-slate-500">Evidence Name</p>
                        <p class="font-medium text-slate-800 mt-1">
                            {{ $evidence->evidence_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Category</p>
                        <p class="font-medium text-slate-800 mt-1">
                            {{ $evidence->evidence_category }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">File Type</p>
                        <p class="font-medium text-slate-800 mt-1 uppercase">
                            {{ $evidence->file_type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Metadata Records</p>
                        <p class="font-medium text-slate-800 mt-1">
                            {{ $metadata->count() }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Metadata Section --}}
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

                <div class="p-6 border-b border-slate-200">
                    <h3 class="font-semibold text-slate-800">
                        Extracted Metadata
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Metadata grouped according to their ExifTool categories.
                    </p>
                </div>

                @if ($metadata->isNotEmpty())

                @foreach ($metadata->groupBy('metadata_type') as $type => $items)

                <div class="border-b border-slate-200 last:border-b-0">

                    {{-- Metadata Group Header --}}
                    <div class="px-6 py-3 bg-slate-50">
                        <h4 class="text-sm font-semibold text-indigo-700">
                            {{ $type }}
                            <span class="text-slate-400 font-normal">
                                ({{ $items->count() }} records)
                            </span>
                        </h4>
                    </div>

                    {{-- Metadata Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[750px] table-fixed divide-y divide-slate-200">
                            <colgroup>
                                <col style="width: 30%">
                                <col style="width: 45%">
                                <col style="width: 25%">
                            </colgroup>

                            <thead class="bg-white">
                                <tr>
                                    <th class="w-[30%] px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Metadata Name
                                    </th>

                                    <th class="w-[45%] px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Metadata Value
                                    </th>

                                    <th class="w-[25%] px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Extracted At
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @foreach ($items as $item)
                                {{-- Do not expose internal server directory paths --}}
                                @if (!($item->metadata_type === 'System' && $item->metadata_name === 'Directory'))

                                <tr class="hover:bg-slate-50 transition-colors">

                                    <td class="px-6 py-3 text-sm font-medium text-slate-700 break-words">
                                        {{ $item->metadata_name }}
                                    </td>

                                    <td class="px-6 py-3 text-sm text-slate-600 break-words">
                                        {{ $item->metadata_value ?? 'N/A' }}
                                    </td>

                                    <td class="px-6 py-3 text-sm text-slate-500 whitespace-nowrap">
                                        {{ $item->extracted_at?->format('d M Y, h:i A') }}
                                    </td>

                                </tr>

                                @endif
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>

                @endforeach

                @else

                <div class="px-6 py-12 text-center">
                    <p class="text-slate-500 font-medium">
                        No metadata available.
                    </p>
                    <p class="text-sm text-slate-400 mt-1">
                        Metadata has not been extracted for this evidence.
                    </p>
                </div>

                @endif

            </div>

        </div>
    </div>
</x-investigator-layout>