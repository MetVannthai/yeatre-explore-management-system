<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-red-800">Invoice management</p>
                <h2 class="mt-1 text-2xl font-bold leading-tight text-gray-900">Invoice History</h2>
            </div>
            <a href="{{ route('invoices.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-800 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                Create Invoice
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @php
                $hasActiveFilters = collect($filters)->contains(fn ($value) => $value !== null && $value !== '');
            @endphp

            @if (session('status'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <section class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Find an invoice</h3>
                        <p class="mt-1 text-sm text-gray-500">Use customer details, status, or invoice and trip dates.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-rose-50 px-3 py-1 text-sm font-semibold text-red-900">
                        {{ number_format($invoices->total()) }} {{ $invoices->total() === 1 ? 'invoice' : 'invoices' }}
                    </span>
                </div>

                <form method="GET" action="{{ route('invoices.index') }}" class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <label class="block sm:col-span-2">
                        <span class="mb-1.5 block text-xs font-semibold text-gray-600">Search invoice, customer, or phone</span>
                        <span class="relative block">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                <path d="m16 16 4 4" stroke-linecap="round" stroke-width="1.8" />
                            </svg>
                            <input name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Invoice number, name, or phone..." class="block min-h-11 w-full rounded-lg border-gray-300 pl-10 text-sm shadow-sm placeholder:text-gray-400 focus:border-red-700 focus:ring-red-700">
                        </span>
                    </label>

                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-gray-600">Status</span>
                        <select name="status" class="block min-h-11 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-red-700 focus:ring-red-700">
                            <option value="">All statuses</option>
                            @foreach (['unpaid', 'partial', 'paid', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="flex min-h-11 items-end gap-2">
                        <button class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-800 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                            Apply filters
                        </button>
                        @if ($hasActiveFilters)
                            <a href="{{ route('invoices.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                                Clear
                            </a>
                        @endif
                    </div>

                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-gray-600">Invoice date from</span>
                        <input type="date" name="invoice_from" value="{{ $filters['invoice_from'] ?? '' }}" class="block min-h-11 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-red-700 focus:ring-red-700">
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-gray-600">Invoice date to</span>
                        <input type="date" name="invoice_to" value="{{ $filters['invoice_to'] ?? '' }}" class="block min-h-11 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-red-700 focus:ring-red-700">
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-gray-600">Trip date from</span>
                        <input type="date" name="trip_from" value="{{ $filters['trip_from'] ?? '' }}" class="block min-h-11 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-red-700 focus:ring-red-700">
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-gray-600">Trip date to</span>
                        <input type="date" name="trip_to" value="{{ $filters['trip_to'] ?? '' }}" class="block min-h-11 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-red-700 focus:ring-red-700">
                    </label>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-1 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Invoice directory</h3>
                        <p class="mt-1 text-sm text-gray-500">View and print invoices, or record additional payments.</p>
                    </div>
                    <p class="text-sm tabular-nums text-gray-500">
                        Showing {{ $invoices->firstItem() ?? 0 }}–{{ $invoices->lastItem() ?? 0 }} of {{ number_format($invoices->total()) }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-rose-50/80 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Invoice</th>
                                <th scope="col" class="px-5 py-3.5">Customer</th>
                                <th scope="col" class="px-5 py-3.5">Invoice / Trip date</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Total</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Balance</th>
                                <th scope="col" class="px-5 py-3.5">Status</th>
                                <th scope="col" class="px-5 py-3.5">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($invoices as $invoice)
                                <tr class="transition hover:bg-rose-50/40">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <a class="font-semibold text-red-900 hover:text-red-700 hover:underline" href="{{ route('invoices.show', $invoice) }}">
                                            {{ $invoice->invoice_no }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a class="font-semibold text-gray-900 hover:text-red-800 hover:underline" href="{{ route('customers.show', $invoice->customer) }}">
                                            {{ $invoice->customer_name_snapshot ?: $invoice->customer->name }}
                                        </a>
                                        <div class="mt-0.5 text-xs text-gray-500">{{ $invoice->customer_phone_snapshot ?: $invoice->customer->phone ?: '—' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        <div>{{ $invoice->invoice_date->format('d-M-Y') }}</div>
                                        <div class="mt-0.5 text-xs text-gray-500">Trip: {{ $invoice->trip_date->format('d-M-Y') }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium tabular-nums text-gray-800">${{ number_format((float) $invoice->total_price, 2) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium tabular-nums {{ (float) $invoice->balance_due > 0 ? 'text-red-800' : 'text-gray-600' }}">${{ number_format((float) $invoice->balance_due, 2) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-emerald-50 text-emerald-700' => $invoice->status === 'paid',
                                            'bg-amber-50 text-amber-700' => $invoice->status === 'partial',
                                            'bg-rose-50 text-red-800' => $invoice->status === 'unpaid',
                                            'bg-gray-100 text-gray-600' => $invoice->status === 'cancelled',
                                        ])>{{ ucfirst($invoice->status) }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <a class="rounded-md px-2 py-1 text-xs font-semibold text-red-800 hover:bg-rose-50" href="{{ route('invoices.show', $invoice) }}">View</a>
                                            @if ($invoice->status !== 'cancelled')
                                                <a class="rounded-md px-2 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-50" href="{{ route('invoices.edit', $invoice) }}">Update</a>
                                            @endif
                                            <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Move this invoice to deleted history?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-md px-2 py-1 text-xs font-semibold text-red-700 hover:bg-rose-50">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-14 text-center">
                                        <div class="mx-auto flex max-w-md flex-col items-center">
                                            <span class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-red-800">
                                                <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path d="M7 3.75h7l4.25 4.5v12H7z" stroke-linejoin="round" stroke-width="1.7" />
                                                    <path d="M14 3.75v4.5h4.25M10 13h5M10 16.5h5" stroke-linecap="round" stroke-width="1.7" />
                                                </svg>
                                            </span>
                                            <p class="font-semibold text-gray-900">{{ $hasActiveFilters ? 'No matching invoices' : 'No invoices yet' }}</p>
                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $hasActiveFilters ? 'Adjust or clear your filters and try again.' : 'Saved invoices will appear here.' }}
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($invoices->hasPages())
                    <div class="border-t border-gray-100 bg-gray-50/60 px-5 py-4 sm:px-6">
                        {{ $invoices->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
