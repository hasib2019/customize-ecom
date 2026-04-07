<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Coupon</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}" class="space-y-6 p-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="code" value="Coupon Code" />
                            <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $coupon->code)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('code')" />
                        </div>
                        <div>
                            <x-input-label for="type" value="Coupon Type" />
                            <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($types as $value => $label)
                                    <option value="{{ $value }}" @selected(old('type', $coupon->type) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('type')" />
                        </div>
                        <div>
                            <x-input-label for="value" value="Value" />
                            <x-text-input id="value" name="value" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('value', $coupon->value)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('value')" />
                        </div>
                        <div>
                            <x-input-label for="minimum_purchase_amount" value="Minimum Purchase Amount" />
                            <x-text-input id="minimum_purchase_amount" name="minimum_purchase_amount" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('minimum_purchase_amount', $coupon->minimum_purchase_amount)" />
                            <x-input-error class="mt-2" :messages="$errors->get('minimum_purchase_amount')" />
                        </div>
                        <div>
                            <x-input-label for="usage_limit" value="Usage Limit" />
                            <x-text-input id="usage_limit" name="usage_limit" type="number" min="1" class="mt-1 block w-full" :value="old('usage_limit', $coupon->usage_limit)" />
                            <x-input-error class="mt-2" :messages="$errors->get('usage_limit')" />
                        </div>
                        <div>
                            <x-input-label for="used_count" value="Used Count" />
                            <x-text-input id="used_count" name="used_count" type="number" min="0" class="mt-1 block w-full" :value="old('used_count', $coupon->used_count)" />
                            <x-input-error class="mt-2" :messages="$errors->get('used_count')" />
                        </div>
                        <div>
                            <x-input-label for="starts_at" value="Starts At" />
                            <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 block w-full" :value="old('starts_at', optional($coupon->starts_at)->format('Y-m-d\\TH:i'))" />
                            <x-input-error class="mt-2" :messages="$errors->get('starts_at')" />
                        </div>
                        <div>
                            <x-input-label for="ends_at" value="Ends At" />
                            <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="mt-1 block w-full" :value="old('ends_at', optional($coupon->ends_at)->format('Y-m-d\\TH:i'))" />
                            <x-input-error class="mt-2" :messages="$errors->get('ends_at')" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="description" value="Description" />
                            <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $coupon->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>
                    </div>

                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_active', $coupon->is_active))>
                        <span class="text-sm font-medium text-gray-700">Active</span>
                    </label>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Update Coupon</x-primary-button>
                        <a href="{{ route('admin.coupons.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
