<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-6 p-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="category_id" value="Category" />
                            <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                        </div>

                        <div>
                            <x-input-label for="brand_id" value="Brand" />
                            <select id="brand_id" name="brand_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">No brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('brand_id')" />
                        </div>

                        <div>
                            <x-input-label for="name" value="Product Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $product->name)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="sku" value="SKU" />
                            <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full" :value="old('sku', $product->sku)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('sku')" />
                        </div>

                        <div>
                            <x-input-label for="barcode" value="Barcode" />
                            <x-text-input id="barcode" name="barcode" type="text" class="mt-1 block w-full" :value="old('barcode', $product->barcode)" />
                            <x-input-error class="mt-2" :messages="$errors->get('barcode')" />
                        </div>

                        <div>
                            <x-input-label for="status" value="Status" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $product->status) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>

                        <div>
                            <x-input-label for="cost_price" value="Cost Price" />
                            <x-text-input id="cost_price" name="cost_price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('cost_price', $product->cost_price)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('cost_price')" />
                        </div>

                        <div>
                            <x-input-label for="price" value="Regular Price" />
                            <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price', $product->price)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('price')" />
                        </div>

                        <div>
                            <x-input-label for="sale_price" value="Sale Price" />
                            <x-text-input id="sale_price" name="sale_price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('sale_price', $product->sale_price)" />
                            <x-input-error class="mt-2" :messages="$errors->get('sale_price')" />
                        </div>

                        <div>
                            <x-input-label for="stock_quantity" value="Current Stock" />
                            <x-text-input id="stock_quantity" name="stock_quantity" type="number" min="0" class="mt-1 block w-full" :value="old('stock_quantity', $product->stock_quantity)" />
                            <x-input-error class="mt-2" :messages="$errors->get('stock_quantity')" />
                        </div>

                        <div>
                            <x-input-label for="min_stock_alert" value="Low Stock Alert" />
                            <x-text-input id="min_stock_alert" name="min_stock_alert" type="number" min="0" class="mt-1 block w-full" :value="old('min_stock_alert', $product->min_stock_alert)" />
                            <x-input-error class="mt-2" :messages="$errors->get('min_stock_alert')" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="short_description" value="Short Description" />
                            <textarea id="short_description" name="short_description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('short_description', $product->short_description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('short_description')" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="description" value="Description" />
                            <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $product->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="track_inventory" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('track_inventory', $product->track_inventory))>
                            <span class="text-sm font-medium text-gray-700">Track inventory</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="has_variants" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('has_variants', $product->has_variants))>
                            <span class="text-sm font-medium text-gray-700">This product will use variants later</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_featured', $product->is_featured))>
                            <span class="text-sm font-medium text-gray-700">Featured product</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_active', $product->is_active))>
                            <span class="text-sm font-medium text-gray-700">Active</span>
                        </label>
                    </div>

                    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        Editing stock here creates a stock adjustment record in the stock movements table.
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Update Product</x-primary-button>
                        <a href="{{ route('admin.products.images.index', $product) }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-900">Manage Images</a>
                        <a href="{{ route('admin.products.stock-adjustments.index', $product) }}" class="text-sm font-medium text-amber-600 hover:text-amber-900">Adjust Stock</a>
                        <a href="{{ route('admin.products.variants.index', $product) }}" class="text-sm font-medium text-sky-600 hover:text-sky-900">Manage Variants</a>
                        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
