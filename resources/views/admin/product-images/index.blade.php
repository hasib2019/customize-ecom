<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Images</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $product->name }}</p>
            </div>
            <a href="{{ route('admin.products.images.create', $product) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Upload Image
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @php
                        $baseImages = $product->images->whereNull('product_variant_id');
                        $variantImages = $product->images->whereNotNull('product_variant_id')->groupBy('product_variant_id');
                    @endphp

                    <div class="space-y-8">
                        <div>
                            <div class="mb-4 flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Base Product Gallery</h3>
                                    <p class="text-sm text-gray-500">Images shown for the product before variant-specific overrides.</p>
                                </div>
                                <span class="text-sm text-gray-500">{{ $baseImages->count() }} image(s)</span>
                            </div>

                            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                                @forelse ($baseImages as $image)
                                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                                        <div class="aspect-[4/3] bg-gray-100">
                                            <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->alt_text ?: $product->name }}" class="h-full w-full object-cover">
                                        </div>
                                        <div class="space-y-3 p-4 text-sm">
                                            <div class="font-medium text-gray-900">{{ $image->alt_text ?: 'No alt text' }}</div>
                                            <div class="text-gray-500">Variant: Base product</div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-gray-500">Order: {{ $image->sort_order }}</span>
                                                @if ($image->is_primary)
                                                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Primary</span>
                                                @endif
                                            </div>

                                            <form method="POST" action="{{ route('admin.products.images.update', [$product, $image]) }}" class="space-y-3">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="product_variant_id" value="">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600">Alt Text</label>
                                                    <input type="text" name="alt_text" value="{{ $image->alt_text }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-600">Sort Order</label>
                                                    <input type="number" min="0" name="sort_order" value="{{ $image->sort_order }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                </div>
                                                <div class="flex items-center justify-between">
                                                    <button type="submit" class="text-indigo-600 hover:text-indigo-800">Save</button>
                                                    <button type="submit" form="delete-image-{{ $image->id }}" class="text-rose-600 hover:text-rose-800">Delete</button>
                                                </div>
                                            </form>

                                            <form method="POST" action="{{ route('admin.products.images.primary', [$product, $image]) }}">
                                                @csrf
                                                <button type="submit" class="text-xs font-medium text-sky-600 hover:text-sky-800">
                                                    {{ $image->is_primary ? 'Primary Image' : 'Make Primary' }}
                                                </button>
                                            </form>

                                            <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Delete this image?');">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-dashed border-gray-300 px-6 py-12 text-center text-gray-500 md:col-span-2 xl:col-span-3">
                                        No base product images uploaded yet.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Variant Galleries</h3>
                                <p class="text-sm text-gray-500">Each variant can maintain its own gallery while still belonging to the same product.</p>
                            </div>

                            <div class="space-y-6">
                                @forelse ($product->variants as $variant)
                                    <div class="rounded-xl border border-gray-200 p-5">
                                        <div class="mb-4 flex items-center justify-between">
                                            <div>
                                                <h4 class="font-semibold text-gray-900">{{ $variant->name ?: $variant->sku }}</h4>
                                                <p class="text-sm text-gray-500">{{ $variant->sku }}</p>
                                            </div>
                                            <span class="text-sm text-gray-500">{{ $variantImages->get($variant->id, collect())->count() }} image(s)</span>
                                        </div>

                                        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                                            @forelse ($variantImages->get($variant->id, collect()) as $image)
                                                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                                                    <div class="aspect-[4/3] bg-gray-100">
                                                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->alt_text ?: $variant->name }}" class="h-full w-full object-cover">
                                                    </div>
                                                    <div class="space-y-3 p-4 text-sm">
                                                        <div class="font-medium text-gray-900">{{ $image->alt_text ?: 'No alt text' }}</div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-gray-500">Order: {{ $image->sort_order }}</span>
                                                            @if ($image->is_primary)
                                                                <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Primary</span>
                                                            @endif
                                                        </div>

                                                        <form method="POST" action="{{ route('admin.products.images.update', [$product, $image]) }}" class="space-y-3">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="product_variant_id" value="{{ $variant->id }}">
                                                            <div>
                                                                <label class="block text-xs font-medium text-gray-600">Alt Text</label>
                                                                <input type="text" name="alt_text" value="{{ $image->alt_text }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                            </div>
                                                            <div>
                                                                <label class="block text-xs font-medium text-gray-600">Sort Order</label>
                                                                <input type="number" min="0" name="sort_order" value="{{ $image->sort_order }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                            </div>
                                                            <div class="flex items-center justify-between">
                                                                <button type="submit" class="text-indigo-600 hover:text-indigo-800">Save</button>
                                                                <button type="submit" form="delete-image-{{ $image->id }}" class="text-rose-600 hover:text-rose-800">Delete</button>
                                                            </div>
                                                        </form>

                                                        <form method="POST" action="{{ route('admin.products.images.primary', [$product, $image]) }}">
                                                            @csrf
                                                            <button type="submit" class="text-xs font-medium text-sky-600 hover:text-sky-800">
                                                                {{ $image->is_primary ? 'Primary Image' : 'Make Primary' }}
                                                            </button>
                                                        </form>

                                                        <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Delete this image?');">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="rounded-xl border border-dashed border-gray-300 px-6 py-10 text-center text-gray-500 md:col-span-2 xl:col-span-3">
                                                    No images uploaded for this variant yet.
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-dashed border-gray-300 px-6 py-12 text-center text-gray-500">
                                        No variants available for variant-specific galleries yet.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
