<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Orders</h2>
            <a href="{{ route('admin.orders.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Create Order
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Order</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Customer</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Items</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Total</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Payment</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($orders as $order)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $order->order_number }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->created_at?->format('Y-m-d H:i') }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">
                                            <div>{{ $order->customer_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->customer_phone ?? $order->customer_email ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $order->items->count() }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ number_format((float) $order->total_amount, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ ucfirst($order->payment_status) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ ucfirst($order->status) }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-800">View</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No orders found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
