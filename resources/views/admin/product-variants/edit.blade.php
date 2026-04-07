<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product Variant</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.products.variants.update', [$product, $variant]) }}" class="space-y-6 p-6">
                    @csrf
                    @method('PUT')

                    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        Base product: {{ $product->name }} | Base SKU: {{ $product->sku }} | Base price: {{ number_format((float) $product->price, 2) }}
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="color_id" value="Color" />
                            <select id="color_id" name="color_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">No color</option>
                                @foreach ($colors as $color)
                                    <option value="{{ $color->id }}" @selected(old('color_id', $variant->color_id) == $color->id)>{{ $color->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('color_id')" />
                        </div>

                        <div>
                            <x-input-label for="size_id" value="Size" />
                            <select id="size_id" name="size_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">No size</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size->id }}" @selected(old('size_id', $variant->size_id) == $size->id)>{{ $size->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('size_id')" />
                        </div>

                        <div>
                            <x-input-label for="name" value="Variant Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $variant->name)" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="sku" value="Variant SKU" />
                            <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full" :value="old('sku', $variant->sku)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('sku')" />
                        </div>

                        <div>
                            <x-input-label for="barcode" value="Barcode" />
                            <x-text-input id="barcode" name="barcode" type="text" class="mt-1 block w-full" :value="old('barcode', $variant->barcode)" />
                            <x-input-error class="mt-2" :messages="$errors->get('barcode')" />
                        </div>

                        <div>
                            <x-input-label for="price" value="Variant Price" />
                            <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price', $variant->price ?? $product->price)" />
                            <x-input-error class="mt-2" :messages="$errors->get('price')" />
                        </div>

                        <div>
                            <x-input-label for="sale_price" value="Sale Price" />
                            <x-text-input id="sale_price" name="sale_price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('sale_price', $variant->sale_price)" />
                            <x-input-error class="mt-2" :messages="$errors->get('sale_price')" />
                        </div>

                        <div>
                            <x-input-label for="stock_quantity" value="Current Stock" />
                            <x-text-input id="stock_quantity" name="stock_quantity" type="number" min="0" class="mt-1 block w-full" :value="old('stock_quantity', $variant->stock_quantity)" />
                            <x-input-error class="mt-2" :messages="$errors->get('stock_quantity')" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_default" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_default', $variant->is_default))>
                            <span class="text-sm font-medium text-gray-700">Set as default variant</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_active', $variant->is_active))>
                            <span class="text-sm font-medium text-gray-700">Active</span>
                        </label>
                    </div>

                    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        Editing stock here creates a variant stock movement record.
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Update Variant</x-primary-button>
                        <a href="{{ route('admin.products.variants.index', $product) }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
