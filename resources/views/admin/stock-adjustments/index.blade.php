<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stock Adjustments</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $product->name }}</p>
            </div>
            <a href="{{ route('admin.products.stock-adjustments.create', $product) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Adjust Stock
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex flex-wrap gap-4 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        <span>Product stock: {{ $product->stock_quantity }}</span>
                        <span>Variant count: {{ $product->variants->count() }}</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Target</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Type</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Supplier</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Reference</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Qty</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Before</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">After</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">User</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Note</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($movements as $movement)
                                    <tr>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $movement->variant?->name ?: ($movement->variant ? $movement->variant->sku : 'Base product') }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ ucfirst(str_replace('_', ' ', $movement->type)) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $movement->supplier?->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $movement->reference ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $movement->quantity }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $movement->previous_stock }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $movement->new_stock }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $movement->user?->name ?? 'System' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $movement->note ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">No stock movement records found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $movements->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
