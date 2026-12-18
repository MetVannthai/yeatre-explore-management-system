<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-red-800">Customer management</p>
                <h2 class="mt-1 text-2xl font-bold leading-tight text-gray-900">Customer History</h2>
            </div>
            <p class="max-w-xl text-sm text-gray-500">Find customer records and review their invoice totals and outstanding balances.</p>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @php
                $hasActiveFilters = $search !== '' || $balanceStatus !== '' || $minSpent !== '' || $maxSpent !== '';
            @endphp

            @if (session('status'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <section class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Find a customer</h3>
                        <p class="mt-1 text-sm text-gray-500">Search by customer name or phone number.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-rose-50 px-3 py-1 text-sm font-semibold text-red-900">
                        {{ number_format($customers->total()) }} {{ $customers->total() === 1 ? 'customer' : 'customers' }}
                    </span>
                </div>

                @if ($invalidSpentRange)
                    <p class="mt-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
                        Minimum total spent cannot exceed maximum total spent.
                    </p>
                @endif

                <form method="GET" action="{{ route('customers.index') }}" class="mt-5 flex flex-wrap items-end gap-3">
                    <div class="w-full sm:w-72">
                        <label class="mb-1.5 block text-xs font-semibold text-gray-600" for="customer-search">Customer</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                <path d="m16 16 4 4" stroke-linecap="round" stroke-width="1.8" />
                            </svg>
                            <input
                                id="customer-search"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search name or phone..."
                                class="block min-h-11 w-full rounded-lg border-gray-300 pl-10 text-sm shadow-sm placeholder:text-gray-400 focus:border-red-700 focus:ring-red-700"
                            >
                        </div>
                    </div>
                    <label class="w-full text-xs font-semibold text-gray-600 sm:w-48">
                        Balance status
                        <select name="balance_status" class="mt-1.5 block min-h-11 w-full rounded-lg border-gray-300 text-sm font-normal shadow-sm focus:border-red-700 focus:ring-red-700">
                            <option value="">Any balance</option>
                            <option value="has_balance" @selected($balanceStatus === 'has_balance')>Has outstanding balance</option>
                            <option value="fully_paid" @selected($balanceStatus === 'fully_paid')>Fully paid</option>
                        </select>
                    </label>
                    <label class="w-full text-xs font-semibold text-gray-600 sm:w-36">
                        Min spent (USD)
                        <input type="number" name="min_spent" min="0" step="0.01" value="{{ $minSpent }}" placeholder="0.00" class="mt-1.5 block min-h-11 w-full rounded-lg border-gray-300 text-sm font-normal shadow-sm focus:border-red-700 focus:ring-red-700">
                    </label>
                    <label class="w-full text-xs font-semibold text-gray-600 sm:w-36">
                        Max spent (USD)
                        <input type="number" name="max_spent" min="0" step="0.01" value="{{ $maxSpent }}" placeholder="0.00" class="mt-1.5 block min-h-11 w-full rounded-lg border-gray-300 text-sm font-normal shadow-sm focus:border-red-700 focus:ring-red-700">
                    </label>
                    <div class="flex min-h-11 items-end gap-2">
                        <button class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-800 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                            Apply filters
                        </button>
                        @if ($hasActiveFilters)
                            <a href="{{ route('customers.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-1 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Customer directory</h3>
                        <p class="mt-1 text-sm text-gray-500">Select a customer to view their invoice history.</p>
                    </div>
                    <p class="text-sm tabular-nums text-gray-500">
                        Showing {{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }} of {{ number_format($customers->total()) }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-rose-50/80 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Customer</th>
                                <th scope="col" class="px-5 py-3.5">Phone</th>
                                <th scope="col" class="px-5 py-3.5">Address</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Invoices</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Total spent</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Balance due</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($customers as $customer)
                                <tr class="transition hover:bg-rose-50/40">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <a class="font-semibold text-red-900 hover:text-red-700 hover:underline" href="{{ route('customers.show', $customer) }}">
                                            {{ $customer->name }}
                                        </a>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $customer->phone ?: '—' }}</td>
                                    <td class="max-w-xs truncate px-5 py-4 text-gray-600">{{ $customer->address ?: '—' }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                            {{ $customer->invoices_count }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium tabular-nums text-gray-800">${{ number_format((float) $customer->invoices_sum_total_price, 2) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium tabular-nums text-gray-800">${{ number_format((float) $customer->invoices_sum_balance_due, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <div class="mx-auto flex max-w-md flex-col items-center">
                                            <span class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-red-800">
                                                <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                                    <path d="m16 16 4 4" stroke-linecap="round" stroke-width="1.8" />
                                                </svg>
                                            </span>
                                            <p class="font-semibold text-gray-900">{{ $hasActiveFilters ? 'No matching customers' : 'No customers yet' }}</p>
                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $hasActiveFilters ? 'Adjust or clear your filters and try again.' : 'Customer records will appear here when an invoice is saved.' }}
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($customers->hasPages())
                    <div class="border-t border-gray-100 bg-gray-50/60 px-5 py-4 sm:px-6">
                        {{ $customers->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
