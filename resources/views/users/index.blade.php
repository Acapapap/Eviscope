<x-app-layout>

    <div class="space-y-6">

        <!-- Page Heading -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    User Management
                </h1>


                @if (session('success'))
                    <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>

                        <p class="text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <p class="text-sm text-slate-500 mt-1">
                    Manage investigator and administrator accounts.
                </p>
            </div>

            <a href="{{ route('users.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700">
                + Create User
            </a>
        </div>


        <!-- User List Card -->
        <div class="bg-white border border-slate-200 rounded-xl">

            <!-- Search and Filter -->
            <div class="p-5 border-b border-slate-200">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">
                            User Accounts
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            {{ $investigators->total() }} user accounts found
                        </p>
                    </div>

                    <form method="GET"
                          action="{{ route('users.index') }}"
                          class="flex flex-col sm:flex-row gap-2">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search name, username or email..."
                            class="w-full sm:w-64 rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >


                        <!-- Role Filter -->
                        <select
                            name="role"
                            class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                        <option value="">All Roles</option>

                        <option value="investigator"
                            {{ request('role') === 'investigator' ? 'selected' : '' }}>
                            Investigator
                        </option>

                        <option value="administrator"
                            {{ request('role') === 'administrator' ? 'selected' : '' }}>
                            Administrator
                        </option>

                        </select>

                        <!--Status Filter-->
                        <select
                            name="status"
                            class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Status</option>

                            <option value="active"
                                {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg">
                            Search
                        </button>

                        <a href="{{ route('users.index') }}"
                           class="border border-slate-300 text-slate-600 text-sm px-4 py-2 rounded-lg text-center hover:bg-slate-50">
                            Reset
                        </a>

                    </form>

                </div>

            </div>


            <!-- Users Table -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                User
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Username
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Email Address
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Role
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Account Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Registered Date
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                Actions
                            </th>
                        </tr>
                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse ($investigators as $investigator)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">

                            <!-- Name -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-semibold">
                                        {{ strtoupper(substr($investigator->name, 0, 1)) }}
                                    </div>

                                    <span class="text-sm font-medium text-gray-900">
                                        {{ $investigator->name }}
                                    </span>
                                </div>
                            </td>

                            <!-- Username -->
                            <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                {{ $investigator->username }}
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                {{ $investigator->email }}
                            </td>

                            <!-- Role -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($investigator->role === 'administrator')
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">
                                        Administrator
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                        Investigator
                                    </span>
                                @endif
                            </td>

                            <!-- Account Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($investigator->account_status === 'active')
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <!-- Registered Date -->
                            <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                {{ $investigator->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Edit Button --}}
                                    <a href="{{ route('users.edit', $investigator->id) }}"
                                        class="text-indigo-600 hover:text-indigo-800 font-medium">
                                        Edit
                                    </a>

                                    {{-- Activate / Deactivate Button --}}
                                    @if ($investigator->id !== auth()->id())
                                        <form action="{{ route('users.toggleStatus', $investigator->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to {{ $investigator->account_status === 'active' ? 'deactivate' : 'activate' }} this account?')">

                                        @csrf
                                        @method('PATCH')

                                        @if ($investigator->account_status === 'active')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-medium">
                                                Deactivate
                                            </button>
                                        @else
                                            <button type="submit"
                                                class="text-green-600 hover:text-green-800 font-medium">
                                                Reactivate
                                            </button>
                                        @endif
                                        </form>
                                    @endif

                                </div>
                            </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="px-5 py-12 text-center">

                                    <div class="flex flex-col items-center gap-2">

                                        <span class="text-slate-400 text-3xl">
                                            &#128100;
                                        </span>

                                        <p class="text-sm font-medium text-slate-700">
                                            No users found
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            Try changing your search or filter.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            
            <!-- Custom Pagination -->
            @if($investigators->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-white flex items-center justify-between">

                {{-- Results Information --}}
                <p class="text-sm text-slate-500">
                    Showing
                    {{ $investigators->firstItem() }}
                    to
                    {{ $investigators->lastItem() }}
                    of
                    {{ $investigators->total() }} results
                </p>

                {{-- Pagination Buttons --}}
                <div class="flex items-center gap-1">

                    {{-- Previous --}}
                    @if ($investigators->onFirstPage())
                        <span class="px-3 py-2 border border-slate-200 rounded-lg text-slate-300 bg-white cursor-not-allowed">
                            &lsaquo;
                        </span>
                    @else
                    <a href="{{ $investigators->previousPageUrl() }}"
                        class="px-3 py-2 border border-slate-200 rounded-lg text-slate-600 bg-white hover:bg-slate-50">
                        &lsaquo;
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($investigators->getUrlRange(1, $investigators->lastPage()) as $page => $url)
                    @if ($page == $investigators->currentPage())
                        <span class="px-4 py-2 border border-indigo-600 rounded-lg bg-indigo-600 text-white text-sm font-medium">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                            class="px-4 py-2 border border-slate-200 rounded-lg bg-white text-slate-600 text-sm hover:bg-slate-50">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Next --}}
                    @if ($investigators->hasMorePages())
                        <a href="{{ $investigators->nextPageUrl() }}"
                            class="px-3 py-2 border border-slate-200 rounded-lg text-slate-600 bg-white hover:bg-slate-50">
                            &rsaquo;
                        </a>
                    @else
                        <span class="px-3 py-2 border border-slate-200 rounded-lg text-slate-300 bg-white cursor-not-allowed">
                            &rsaquo;
                        </span>
                    @endif

                </div>
            </div>
        @endif

        </div>

    </div>

</x-app-layout>
