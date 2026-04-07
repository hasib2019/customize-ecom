<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Coupon Details</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $coupon->code }}</p>
            </div>
            <a href="{{ route('admin.coupons.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Back to Coupons</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="space-y-4 p-6 text-sm text-gray-700">
                    <div><span class="font-medium">Code:</span> {{ $coupon->code }}</div>
                    <div><span class="font-medium">Type:</span> {{ ucfirst($coupon->type) }}</div>
                    <div><span class="font-medium">Value:</span> {{ number_format((float) $coupon->value, 2) }}</div>
                    <div><span class="font-medium">Minimum Purchase:</span> {{ number_format((float) $coupon->minimum_purchase_amount, 2) }}</div>
                    <div><span class="font-medium">Usage:</span> {{ $coupon->used_count }}{{ $coupon->usage_limit ? ' / '.$coupon->usage_limit : '' }}</div>
                    <div><span class="font-medium">Starts At:</span> {{ $coupon->starts_at?->format('Y-m-d H:i') ?? 'N/A' }}</div>
                    <div><span class="font-medium">Ends At:</span> {{ $coupon->ends_at?->format('Y-m-d H:i') ?? 'N/A' }}</div>
                    <div><span class="font-medium">Status:</span> {{ $coupon->is_active ? 'Active' : 'Inactive' }}</div>
                    <div><span class="font-medium">Description:</span> {{ $coupon->description ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
