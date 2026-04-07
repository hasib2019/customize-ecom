<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Order Details</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $order->order_number }}</p>
            </div>
            <div class="flex items-center gap-3">
                @if ($order->invoice)
                    <a href="{{ route('admin.invoices.show', $order->invoice) }}" class="text-sm font-medium text-sky-600 hover:text-sky-900">View Invoice</a>
                @else
                    <form method="POST" action="{{ route('admin.invoices.generate', $order) }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-sky-600 hover:text-sky-900">Generate Invoice</button>
                    </form>
                @endif
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Back to Orders</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg lg:col-span-2">
                    <div class="p-6 text-gray-900">
                        <h3 class="mb-4 text-lg font-semibold">Items</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">SKU</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Qty</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Price</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Line Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($order->items as $item)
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
                            <h3 class="text-lg font-semibold text-gray-900">Customer</h3>
                            <div><span class="font-medium">Name:</span> {{ $order->customer_name }}</div>
                            <div><span class="font-medium">Email:</span> {{ $order->customer_email ?? 'N/A' }}</div>
                            <div><span class="font-medium">Phone:</span> {{ $order->customer_phone ?? 'N/A' }}</div>
                            <div><span class="font-medium">Address:</span> {{ $order->shipping_address ?? 'N/A' }}</div>
                            <div><span class="font-medium">Created By:</span> {{ $order->user?->name ?? 'System' }}</div>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div class="space-y-4 p-6 text-sm text-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900">Totals & Status</h3>
                            <div><span class="font-medium">Subtotal:</span> {{ number_format((float) $order->subtotal, 2) }}</div>
                            <div><span class="font-medium">Discount:</span> {{ number_format((float) $order->discount_amount, 2) }}</div>
                            <div><span class="font-medium">Shipping:</span> {{ number_format((float) $order->shipping_amount, 2) }}</div>
                            <div><span class="font-medium">Total:</span> {{ number_format((float) $order->total_amount, 2) }}</div>

                            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700">Order Status</label>
                                    <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="payment_status" class="block text-sm font-medium text-gray-700">Payment Status</label>
                                    <select id="payment_status" name="payment_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach (['pending', 'paid', 'failed', 'refunded'] as $status)
                                            <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div class="space-y-4 p-6 text-sm text-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900">Delivery</h3>
                            <form method="POST" action="{{ route('admin.orders.update-delivery', $order) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="courier_id" class="block text-sm font-medium text-gray-700">Courier</label>
                                    <select id="courier_id" name="courier_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">No courier assigned</option>
                                        @foreach ($couriers as $courier)
                                            <option value="{{ $courier->id }}" @selected($order->courier_id === $courier->id)>{{ $courier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="tracking_number" class="block text-sm font-medium text-gray-700">Tracking Number</label>
                                    <input id="tracking_number" name="tracking_number" type="text" value="{{ old('tracking_number', $order->tracking_number) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="delivery_status" class="block text-sm font-medium text-gray-700">Delivery Status</label>
                                    <select id="delivery_status" name="delivery_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach (['pending', 'assigned', 'in_transit', 'delivered', 'returned'] as $status)
                                            <option value="{{ $status }}" @selected($order->delivery_status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="shipped_at" class="block text-sm font-medium text-gray-700">Shipped At</label>
                                    <input id="shipped_at" name="shipped_at" type="datetime-local" value="{{ old('shipped_at', optional($order->shipped_at)->format('Y-m-d\\TH:i')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="delivered_at" class="block text-sm font-medium text-gray-700">Delivered At</label>
                                    <input id="delivered_at" name="delivered_at" type="datetime-local" value="{{ old('delivered_at', optional($order->delivered_at)->format('Y-m-d\\TH:i')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-500">
                                    Update Delivery
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
