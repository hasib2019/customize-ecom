<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Supplier Analytics</h2>
                <p class="mt-1 text-sm text-gray-500">Purchase totals and supplier contribution overview.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Suppliers</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $supplierCount }}</div>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Active Suppliers</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $activeSupplierCount }}</div>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Purchased Quantity</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ $totalPurchaseQty }}</div>
                </div>
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Estimated Purchase Cost</div>
                    <div class="mt-2 text-2xl font-semibold text-gray-900">{{ number_format($totalEstimatedCost, 2) }}</div>
                </div>
            </div>

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Supplier</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Purchases</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Quantity</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Estimated Cost</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Latest Purchase</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($supplierStats as $supplier)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $supplier->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $supplier->contact_person ?? 'No contact person' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $supplier->purchase_count }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $supplier->total_quantity }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ number_format((float) $supplier->estimated_cost, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $supplier->latest_purchase_at ? \Illuminate\Support\Carbon::parse($supplier->latest_purchase_at)->format('Y-m-d H:i') : 'N/A' }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.purchases.index', ['supplier_id' => $supplier->id]) }}" class="text-sky-600 hover:text-sky-800">View Purchases</a>
                                                <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">No supplier analytics available yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
