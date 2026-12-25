<x-app-layout>

<div class="p-6 space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Audit Trail</h1>
        <p class="text-sm text-gray-500 mt-1">
            Monitor and review activities performed across EviScope.
        </p>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Activities</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalActivities }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Successful Activities</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $successfulActivities }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Failed Activities</p>
            <h2 class="text-3xl font-bold text-red-600 mt-2">
                {{ $failedActivities }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Today's Activities</p>
            <h2 class="text-3xl font-bold text-indigo-600 mt-2">
                {{ $todaysActivities }}
            </h2>
        </div>

    </div>

    {{-- Activity Records --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800">
                Activity Records
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View and track recorded system activities.
            </p>
        </div>

        {{-- Search and Filters --}}
        <form method="GET" action="{{ route('audit-trail.index') }}"
            class="p-5 flex flex-col lg:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search activity..."
                class="flex-1 rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

            <select name="module"
                class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All Modules</option>
                @foreach ($modules as $module)
                    <option value="{{ $module }}"
                        {{ request('module') == $module ? 'selected' : '' }}>
                        {{ $module }}
                    </option>
                @endforeach
            </select>

            <select name="status"
                class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All Status</option>
                <option value="Success" {{ request('status') == 'Success' ? 'selected' : '' }}>
                    Success
                </option>
                <option value="Failed" {{ request('status') == 'Failed' ? 'selected' : '' }}>
                    Failed
                </option>
            </select>

            <button type="submit"
                class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
                Filter
            </button>

            <a href="{{ route('audit-trail.index') }}"
                class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium text-center">
                Reset
            </a>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">

                <thead class="bg-gray-50">
                    <tr class="text-left text-xs font-semibold text-gray-500 uppercase">
                        <th class="px-5 py-4">User</th>
                        <th class="px-5 py-4">Activity</th>
                        <th class="px-5 py-4">Module</th>
                        <th class="px-5 py-4">IP Address</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Date & Time</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 text-sm">

                    @forelse ($activities as $activity)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $activity->user?->name ?? 'Deleted User' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $activity->user?->email ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $activity->action_type }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $activity->action_desc }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $activity->module ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $activity->ip_address ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($activity->action_status === 'Success')
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Success
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Failed
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                {{ $activity->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="text-gray-500 font-medium">
                                    No activity records found.
                                </p>
                                <p class="text-gray-400 text-xs mt-1">
                                    Activity records will appear here when system activities are logged.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $activities->links() }}
        </div>

    </div>

</div>
</x-app-layout>
