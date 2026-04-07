<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Coupons</h2>
            <a href="{{ route('admin.coupons.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Create Coupon
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Code</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Type</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Value</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Minimum</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Usage</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($coupons as $coupon)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-gray-900">{{ $coupon->code }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ ucfirst($coupon->type) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ number_format((float) $coupon->value, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ number_format((float) $coupon->minimum_purchase_amount, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $coupon->used_count }}{{ $coupon->usage_limit ? ' / '.$coupon->usage_limit : '' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $coupon->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.coupons.show', $coupon) }}" class="text-sky-600 hover:text-sky-800">View</a>
                                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Delete this coupon?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-600 hover:text-rose-800">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No coupons found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $coupons->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
