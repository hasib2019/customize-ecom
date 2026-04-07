<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Invoice Details</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $invoice->invoice_number }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.invoices.print', $invoice) }}" class="text-sm font-medium text-sky-600 hover:text-sky-900">Print View</a>
                <a href="{{ route('admin.invoices.export', $invoice) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Export HTML</a>
                <a href="{{ route('admin.invoices.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Back to Invoices</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg lg:col-span-2">
                    <div class="p-6 text-gray-900">
                        <h3 class="mb-4 text-lg font-semibold">Order Items</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">SKU</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Qty</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Unit Price</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Line Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($invoice->order->items as $item)
                                        <tr>
                                            <td class="px-4 py-3 text-gray-700">{{ $item->product_name }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $item->sku }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $item->quantity }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ number_format((float) $item->unit_price, 2) }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ number_format((float) $item->line_total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div class="space-y-3 p-6 text-sm text-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900">Invoice Summary</h3>
                            <div><span class="font-medium">Order:</span> {{ $invoice->order->order_number }}</div>
                            <div><span class="font-medium">Customer:</span> {{ $invoice->order->customer_name }}</div>
                            <div><span class="font-medium">Total:</span> {{ number_format((float) $invoice->total_amount, 2) }}</div>
                            <div><span class="font-medium">Issued At:</span> {{ $invoice->issued_at?->format('Y-m-d H:i') }}</div>
                            <div><span class="font-medium">Due At:</span> {{ $invoice->due_at?->format('Y-m-d H:i') ?? 'N/A' }}</div>
                            <div><span class="font-medium">Notes:</span> {{ $invoice->notes ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div class="space-y-4 p-6 text-sm text-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900">Update Invoice</h3>
                            <form method="POST" action="{{ route('admin.invoices.update-status', $invoice) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700">Invoice Status</label>
                                    <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach (['issued', 'paid', 'cancelled'] as $status)
                                            <option value="{{ $status }}" @selected($invoice->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="due_at" class="block text-sm font-medium text-gray-700">Due At</label>
                                    <input id="due_at" name="due_at" type="datetime-local" value="{{ old('due_at', optional($invoice->due_at)->format('Y-m-d\\TH:i')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                                    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $invoice->notes) }}</textarea>
                                </div>
                                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                                    Update Invoice
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
