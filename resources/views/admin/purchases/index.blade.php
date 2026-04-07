<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Purchase History</h2>
                <p class="mt-1 text-sm text-gray-500">Supplier-linked purchase entries from inventory movements.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Purchase Entries</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $totalEntries }}</div>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Total Quantity</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $totalQuantity }}</div>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Estimated Cost</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ number_format($estimatedCost, 2) }}</div>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Active Suppliers Used</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $activeSuppliers }}</div>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="space-y-6 p-6 text-gray-900">
                    <form method="GET" action="{{ route('admin.purchases.index') }}" class="grid gap-4 md:grid-cols-4">
                        <div>
                            <label for="supplier_id" class="block text-sm font-medium text-gray-700">Supplier Filter</label>
                            <select id="supplier_id" name="supplier_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All suppliers</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected($selectedSupplierId === $supplier->id)>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end gap-3">
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Filter</button>
                            <a href="{{ route('admin.purchases.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Supplier</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Reference</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Qty</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Estimated Cost</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Created By</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($purchaseEntries as $entry)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $entry->product->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $entry->variant?->name ?? 'Base product' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $entry->supplier?->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $entry->reference ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $entry->quantity }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ number_format((float) $entry->product->cost_price * $entry->quantity, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $entry->user?->name ?? 'System' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No purchase entries found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $purchaseEntries->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
