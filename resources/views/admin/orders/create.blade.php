<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Order</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.orders.store') }}" class="space-y-6 p-6">
                    @csrf

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="customer_name" value="Customer Name" />
                            <x-text-input id="customer_name" name="customer_name" type="text" class="mt-1 block w-full" :value="old('customer_name')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('customer_name')" />
                        </div>
                        <div>
                            <x-input-label for="customer_phone" value="Customer Phone" />
                            <x-text-input id="customer_phone" name="customer_phone" type="text" class="mt-1 block w-full" :value="old('customer_phone')" />
                            <x-input-error class="mt-2" :messages="$errors->get('customer_phone')" />
                        </div>
                        <div>
                            <x-input-label for="customer_email" value="Customer Email" />
                            <x-text-input id="customer_email" name="customer_email" type="email" class="mt-1 block w-full" :value="old('customer_email')" />
                            <x-input-error class="mt-2" :messages="$errors->get('customer_email')" />
                        </div>
                        <div>
                            <x-input-label for="status" value="Order Status" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', 'pending') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>
                        <div>
                            <x-input-label for="payment_status" value="Payment Status" />
                            <select id="payment_status" name="payment_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($paymentStatuses as $value => $label)
                                    <option value="{{ $value }}" @selected(old('payment_status', 'pending') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('payment_status')" />
                        </div>
                        <div>
                            <x-input-label for="discount_amount" value="Discount Amount" />
                            <x-text-input id="discount_amount" name="discount_amount" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('discount_amount', 0)" />
                            <x-input-error class="mt-2" :messages="$errors->get('discount_amount')" />
                        </div>
                        <div>
                            <x-input-label for="shipping_amount" value="Shipping Amount" />
                            <x-text-input id="shipping_amount" name="shipping_amount" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('shipping_amount', 0)" />
                            <x-input-error class="mt-2" :messages="$errors->get('shipping_amount')" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="shipping_address" value="Shipping Address" />
                            <textarea id="shipping_address" name="shipping_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('shipping_address') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('shipping_address')" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="notes" value="Notes" />
                            <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 p-5">
                        <h3 class="text-lg font-semibold text-gray-900">Order Items</h3>
                        <p class="mb-4 text-sm text-gray-500">The first version uses up to three line items to keep manual admin order entry simple.</p>

                        <div class="space-y-6">
                            @for ($i = 0; $i < 3; $i++)
                                <div class="grid gap-4 rounded-lg border border-gray-100 p-4 md:grid-cols-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Product</label>
                                        <select name="items[{{ $i }}][product_id]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">Select product</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}" @selected(old("items.$i.product_id") == $product->id)>{{ $product->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Variant</label>
                                        <select name="items[{{ $i }}][product_variant_id]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">No variant</option>
                                            @foreach ($products as $product)
                                                @foreach ($product->activeVariants as $variant)
                                                    <option value="{{ $variant->id }}" @selected(old("items.$i.product_variant_id") == $variant->id)>{{ $product->name }} - {{ $variant->name ?: $variant->sku }}</option>
                                                @endforeach
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                        <input name="items[{{ $i }}][quantity]" type="number" min="1" value="{{ old("items.$i.quantity", $i === 0 ? 1 : null) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Unit Price</label>
                                        <input name="items[{{ $i }}][unit_price]" type="number" step="0.01" min="0" value="{{ old("items.$i.unit_price") }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <x-input-error class="mt-4" :messages="$errors->get('items')" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Create Order</x-primary-button>
                        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
