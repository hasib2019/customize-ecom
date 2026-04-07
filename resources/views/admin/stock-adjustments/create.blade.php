<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Adjust Stock</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.products.stock-adjustments.store', $product) }}" class="space-y-6 p-6">
                    @csrf

                    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        Product: {{ $product->name }} | Current base stock: {{ $product->stock_quantity }}
                    </div>

                    <div>
                        <x-input-label for="movement_type" value="Movement Type" />
                        <select id="movement_type" name="movement_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach ($movementTypes as $value => $label)
                                <option value="{{ $value }}" @selected(old('movement_type', 'manual_adjustment') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('movement_type')" />
                    </div>

                    <div>
                        <x-input-label for="product_variant_id" value="Adjustment Target" />
                        <select id="product_variant_id" name="product_variant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Base product stock</option>
                            @foreach ($product->variants as $variant)
                                <option value="{{ $variant->id }}" @selected(old('product_variant_id') == $variant->id)>
                                    {{ $variant->name ?: $variant->sku }} (Current: {{ $variant->stock_quantity }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('product_variant_id')" />
                    </div>

                    <div>
                        <x-input-label for="direction" value="Direction" />
                        <select id="direction" name="direction" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="in" @selected(old('direction', 'in') === 'in')>Stock In</option>
                            <option value="out" @selected(old('direction') === 'out')>Stock Out</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('direction')" />
                    </div>

                    <div>
                        <x-input-label for="supplier_id" value="Supplier" />
                        <select id="supplier_id" name="supplier_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">No supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Required for purchase entries.</p>
                        <x-input-error class="mt-2" :messages="$errors->get('supplier_id')" />
                    </div>

                    <div>
                        <x-input-label for="quantity" value="Adjustment Quantity" />
                        <x-text-input id="quantity" name="quantity" type="number" class="mt-1 block w-full" :value="old('quantity')" required />
                        <p class="mt-1 text-xs text-gray-500">Enter a positive quantity. Direction and movement type decide whether stock goes in or out.</p>
                        <x-input-error class="mt-2" :messages="$errors->get('quantity')" />
                    </div>

                    <div>
                        <x-input-label for="reference" value="Reference" />
                        <x-text-input id="reference" name="reference" type="text" class="mt-1 block w-full" :value="old('reference')" />
                        <x-input-error class="mt-2" :messages="$errors->get('reference')" />
                    </div>

                    <div>
                        <x-input-label for="note" value="Note" />
                        <textarea id="note" name="note" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('note') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('note')" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Save Adjustment</x-primary-button>
                        <a href="{{ route('admin.products.stock-adjustments.index', $product) }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
