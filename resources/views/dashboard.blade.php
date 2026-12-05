<x-app-layout>

    <div class="space-y-6">

        <!-- Dashboard Heading -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Admin Dashboard
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    System overview
                </p>
            </div>
        </div>


        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- Registered Investigators -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">
                    Registered Investigators
                </p>

                <h2 class="text-2xl font-bold text-slate-900 mt-1">
                    {{ $registeredInvestigators ?? 0 }}
                </h2>
            </div>


            <!-- Active Detection Rules -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">
                    Active Detection Rules
                </p>

                <h2 class="text-2xl font-bold text-slate-900 mt-1">
                    {{ $activeDetectionRules ?? 0 }}
                </h2>
            </div>


            <!-- Total Cases -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">
                    Total Cases
                </p>

                <h2 class="text-2xl font-bold text-slate-900 mt-1">
                    {{ $totalCases ?? 0 }}
                </h2>
            </div>


            <!-- Open Cases -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <p class="text-xs text-slate-500">
                    Open Cases
                </p>

                <h2 class="text-2xl font-bold text-orange-500 mt-1">
                    {{ $openCases ?? 0 }}
                </h2>
            </div>

        </div>


        <!-- Recent Activity and Case Category -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

            <!-- Recent System Activity -->
            <div class="xl:col-span-2 bg-white border border-slate-200 rounded-xl p-5">

                <h2 class="text-sm font-semibold text-slate-900 mb-4">
                    Recent System Activity
                </h2>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="py-3 text-xs font-medium text-slate-500 uppercase">
                                    Time
                                </th>

                                <th class="py-3 text-xs font-medium text-slate-500 uppercase">
                                    User
                                </th>

                                <th class="py-3 text-xs font-medium text-slate-500 uppercase">
                                    Activity
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse(($recentActivities ?? collect()) as $activity)

                                <tr>
                                    <td class="py-4 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $activity->created_at?->format('H:i') ?? '-' }}
                                    </td>

                                    <td class="py-4 text-xs font-medium text-slate-800 whitespace-nowrap">
                                        {{ $activity->user?->username ?? $activity->user?->name ?? 'System' }}
                                    </td>

                                    <td class="py-4 text-xs text-slate-600">
                                        {{ $activity->action_desc }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="py-8 text-center text-sm text-slate-400">
                                        No system activity recorded yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- Cases by Category -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">

                <h2 class="text-sm font-semibold text-slate-900 mb-5">
                    Cases by Category
                </h2>

                @php
                    $phishingCount = $phishingCases ?? 0;
                    $impersonationCount = $impersonationCases ?? 0;

                    $categoryTotal = $phishingCount + $impersonationCount;

                    $phishingPercentage = $categoryTotal > 0
                        ? ($phishingCount / $categoryTotal) * 100
                        : 0;

                    $impersonationPercentage = $categoryTotal > 0
                        ? ($impersonationCount / $categoryTotal) * 100
                        : 0;
                @endphp


                <!-- Phishing -->
                <div class="mb-5">

                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-slate-600">
                            Phishing
                        </span>

                        <span class="text-xs font-medium text-slate-800">
                            {{ $phishingCount }}
                        </span>
                    </div>

                    <div class="w-full bg-slate-200 rounded-full h-1.5">
                        <div class="bg-purple-600 h-1.5 rounded-full"
                             style="width: {{ $phishingPercentage }}%">
                        </div>
                    </div>

                </div>


                <!-- AI Impersonation -->
                <div>

                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-slate-600">
                            AI Impersonation
                        </span>

                        <span class="text-xs font-medium text-slate-800">
                            {{ $impersonationCount }}
                        </span>
                    </div>

                    <div class="w-full bg-slate-200 rounded-full h-1.5">
                        <div class="bg-purple-600 h-1.5 rounded-full"
                             style="width: {{ $impersonationPercentage }}%">
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
