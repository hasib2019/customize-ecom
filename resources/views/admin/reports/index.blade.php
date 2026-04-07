<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('admin.reports.index') }}" class="grid gap-4 md:grid-cols-3">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input id="start_date" name="start_date" type="date" value="{{ $startDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                            <input id="end_date" name="end_date" type="date" value="{{ $endDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="flex items-end gap-3">
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Apply Filter</button>
                            <a href="{{ route('admin.reports.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-xl bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Orders</div><div class="mt-2 text-2xl font-semibold text-gray-900">{{ $totalOrders }}</div></div>
                <div class="rounded-xl bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Paid Revenue</div><div class="mt-2 text-2xl font-semibold text-gray-900">{{ number_format((float) $paidRevenue, 2) }}</div></div>
                <div class="rounded-xl bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Pending Orders</div><div class="mt-2 text-2xl font-semibold text-gray-900">{{ $pendingOrders }}</div></div>
                <div class="rounded-xl bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Delivered Orders</div><div class="mt-2 text-2xl font-semibold text-gray-900">{{ $deliveredOrders }}</div></div>
                <div class="rounded-xl bg-white p-5 shadow-sm"><div class="text-sm text-gray-500">Suppliers</div><div class="mt-2 text-2xl font-semibold text-gray-900">{{ $supplierCount }}</div></div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="mb-4 text-lg font-semibold">Inventory Snapshot</h3>
                        <div class="space-y-2 text-sm text-gray-700">
                            <div><span class="font-medium">Products:</span> {{ $productCount }}</div>
                            <div><span class="font-medium">Variants:</span> {{ $variantCount }}</div>
                            <div><span class="font-medium">Purchased Qty:</span> {{ $purchaseQuantity }}</div>
                            <div><span class="font-medium">Sold Qty:</span> {{ $soldQuantity }}</div>
                        </div>

                        <div class="mt-6">
                            <h4 class="mb-3 font-semibold text-gray-900">Low Stock Products</h4>
                            <div class="space-y-2 text-sm text-gray-700">
                                @forelse ($lowStockProducts as $product)
                                    <div>{{ $product->name }} - {{ $product->stock_quantity }}</div>
                                @empty
                                    <div class="text-gray-500">No low stock products found.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="mb-4 text-lg font-semibold">Recent Orders</h3>
                        <div class="space-y-3 text-sm text-gray-700">
                            @forelse ($recentOrders as $order)
                                <div class="rounded-lg border border-gray-200 p-3">
                                    <div class="font-medium text-gray-900">{{ $order->order_number }}</div>
                                    <div>{{ $order->customer_name }}</div>
                                    <div>Total: {{ number_format((float) $order->total_amount, 2) }}</div>
                                    <div>Status: {{ ucfirst($order->status) }}</div>
                                </div>
                            @empty
                                <div class="text-gray-500">No recent orders found.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
