<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
            <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Category</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">SKU</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Price</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Stock</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $product->brand?->name ?? 'No brand' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $product->sku }}</td>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ number_format((float) $product->price, 2) }}
                                            @if ($product->sale_price)
                                                <div class="text-xs text-emerald-600">Sale: {{ number_format((float) $product->sale_price, 2) }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $product->stock_quantity }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.products.images.index', $product) }}" class="text-emerald-600 hover:text-emerald-800">Images</a>
                                                <a href="{{ route('admin.products.stock-adjustments.index', $product) }}" class="text-amber-600 hover:text-amber-800">Stock</a>
                                                <a href="{{ route('admin.products.variants.index', $product) }}" class="text-sky-600 hover:text-sky-800">Variants</a>
                                                <a href="{{ route('admin.products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-600 hover:text-rose-800">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No products found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
