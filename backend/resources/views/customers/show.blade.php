<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $customer->name }}</h2>
            <a href="{{ route('customers.index') }}" class="text-sm text-red-800 underline">Back to customers</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 rounded-lg bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><div class="text-xs uppercase text-gray-500">Phone</div><div class="font-medium">{{ $customer->phone ?: '-' }}</div></div>
                <div><div class="text-xs uppercase text-gray-500">Address</div><div class="font-medium">{{ $customer->address ?: '-' }}</div></div>
                <div><div class="text-xs uppercase text-gray-500">Total spent</div><div class="font-semibold">${{ number_format((float) $totalSpent, 2) }}</div></div>
                <div><div class="text-xs uppercase text-gray-500">Total balance due</div><div class="font-semibold">${{ number_format((float) $totalBalance, 2) }}</div></div>
            </section>

            <section class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4 font-semibold">Past invoices</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-red-50 text-left text-xs uppercase tracking-wide text-gray-600">
                            <tr>
                                <th class="px-4 py-3">Invoice</th>
                                <th class="px-4 py-3">Invoice date</th>
                                <th class="px-4 py-3">Trip date</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-right">Balance</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">View</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($customer->invoices as $invoice)
                                <tr>
                                    <td class="px-4 py-3 font-semibold">{{ $invoice->invoice_no }}</td>
                                    <td class="px-4 py-3">{{ $invoice->invoice_date->format('d-M-Y') }}</td>
                                    <td class="px-4 py-3">{{ $invoice->trip_date->format('d-M-Y') }}</td>
                                    <td class="px-4 py-3 text-right">${{ number_format((float) $invoice->total_price, 2) }}</td>
                                    <td class="px-4 py-3 text-right">${{ number_format((float) $invoice->balance_due, 2) }}</td>
                                    <td class="px-4 py-3">{{ ucfirst($invoice->status) }}</td>
                                    <td class="px-4 py-3"><a class="text-red-800 underline" href="{{ route('invoices.show', $invoice) }}">Open</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-gray-500">No invoices saved for this customer.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
