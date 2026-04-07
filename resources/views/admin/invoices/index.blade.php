<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Invoices</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Invoice</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Order</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Customer</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Total</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Issued</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($invoices as $invoice)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $invoice->invoice_number }}</div>
                                            <div class="text-xs text-gray-500">{{ $invoice->due_at?->format('Y-m-d') ?? 'No due date' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $invoice->order->order_number }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $invoice->order->customer_name }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ number_format((float) $invoice->total_amount, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ ucfirst($invoice->status) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $invoice->issued_at?->format('Y-m-d') }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-indigo-600 hover:text-indigo-800">View</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No invoices found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $invoices->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
