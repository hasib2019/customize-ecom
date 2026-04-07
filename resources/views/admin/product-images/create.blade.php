<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Upload Product Image</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="space-y-6 p-6">
                    @csrf

                    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        Product: {{ $product->name }}
                    </div>

                    <div>
                        <x-input-label for="product_variant_id" value="Variant" />
                        <select id="product_variant_id" name="product_variant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Base product image</option>
                            @foreach ($product->variants as $variant)
                                <option value="{{ $variant->id }}" @selected(old('product_variant_id') == $variant->id)>{{ $variant->name ?: $variant->sku }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('product_variant_id')" />
                    </div>

                    <div>
                        <x-input-label for="image" value="Image File" />
                        <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>

                    <div>
                        <x-input-label for="alt_text" value="Alt Text" />
                        <x-text-input id="alt_text" name="alt_text" type="text" class="mt-1 block w-full" :value="old('alt_text')" />
                        <x-input-error class="mt-2" :messages="$errors->get('alt_text')" />
                    </div>

                    <div>
                        <x-input-label for="sort_order" value="Sort Order" />
                        <x-text-input id="sort_order" name="sort_order" type="number" min="0" class="mt-1 block w-full" :value="old('sort_order', 0)" />
                        <x-input-error class="mt-2" :messages="$errors->get('sort_order')" />
                    </div>

                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="is_primary" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_primary', false))>
                        <span class="text-sm font-medium text-gray-700">Set as primary image</span>
                    </label>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Upload Image</x-primary-button>
                        <a href="{{ route('admin.products.images.index', $product) }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
