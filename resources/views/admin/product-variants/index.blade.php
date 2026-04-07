<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Variants</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $product->name }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.variants.generate', $product) }}" class="rounded-lg border border-indigo-200 px-4 py-2 text-sm font-semibold text-indigo-700 transition hover:border-indigo-300 hover:text-indigo-900">
                    Generate Variants
                </a>
                <a href="{{ route('admin.products.variants.create', $product) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                    Add Variant
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex items-center gap-4 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        <span>Base SKU: {{ $product->sku }}</span>
                        <span>Base Price: {{ number_format((float) $product->price, 2) }}</span>
                        <span>Base Stock: {{ $product->stock_quantity }}</span>
                    </div>

                    <div class="mb-6 flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('admin.products.variants.regenerate', $product) }}" onsubmit="return confirm('Regenerate all missing variant combinations from active attribute values?');">
                            @csrf
                            <button type="submit" class="rounded-lg border border-indigo-200 px-4 py-2 text-sm font-semibold text-indigo-700 transition hover:border-indigo-300 hover:text-indigo-900">
                                Regenerate Missing Variants
                            </button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('admin.products.variants.bulk-update', $product) }}" class="space-y-6">
                        @csrf

                        <div class="grid gap-4 rounded-xl border border-gray-200 p-4 md:grid-cols-4">
                            <div>
                                <label for="bulk_price" class="block text-sm font-medium text-gray-700">Bulk Price</label>
                                <input id="bulk_price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="bulk_sale_price" class="block text-sm font-medium text-gray-700">Bulk Sale Price</label>
                                <input id="bulk_sale_price" name="sale_price" type="number" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="status_action" class="block text-sm font-medium text-gray-700">Status Action</label>
                                <select id="status_action" name="status_action" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="keep">Keep Current</option>
                                    <option value="activate">Activate Selected</option>
                                    <option value="deactivate">Deactivate Selected</option>
                                    <option value="delete">Delete Selected</option>
                                </select>
                            </div>
                            <div>
                                <label for="default_variant_id" class="block text-sm font-medium text-gray-700">Default Variant</label>
                                <select id="default_variant_id" name="default_variant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Do not change</option>
                                    @foreach ($product->variants as $variant)
                                        <option value="{{ $variant->id }}">{{ $variant->name ?: $variant->sku }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-4">
                                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-800">
                                    Apply To Selected Variants
                                </button>
                                <p class="mt-2 text-xs text-gray-500">
                                    Deleting selected variants removes them from this product. If the default variant is deleted, the next remaining variant becomes default automatically.
                                </p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Select</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Variant</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">SKU</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Price</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Stock</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Flags</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($product->variants as $variant)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <input type="checkbox" name="variant_ids[]" value="{{ $variant->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $variant->name ?: 'Variant' }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ $variant->color?->name ?? 'No color' }} / {{ $variant->size?->name ?? 'No size' }}
                                            </div>
                                            @if ($variant->attributeValues->isNotEmpty())
                                                <div class="mt-1 text-xs text-gray-500">
                                                    {{ $variant->attributeValues->map(fn ($value) => $value->attribute->name . ': ' . $value->name)->join(' | ') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $variant->sku }}</td>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ number_format((float) ($variant->price ?? $product->price), 2) }}
                                            @if ($variant->sale_price)
                                                <div class="text-xs text-emerald-600">Sale: {{ number_format((float) $variant->sale_price, 2) }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $variant->stock_quantity }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-2">
                                                @if ($variant->is_default)
                                                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Default</span>
                                                @endif
                                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $variant->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                    {{ $variant->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.products.variants.edit', [$product, $variant]) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                                <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}" onsubmit="return confirm('Delete this variant?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-600 hover:text-rose-800">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No variants found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
