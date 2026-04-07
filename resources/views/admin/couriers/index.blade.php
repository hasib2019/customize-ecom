<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Couriers</h2>
            <a href="{{ route('admin.couriers.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Add Courier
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
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Name</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Contact</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tracking URL</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($couriers as $courier)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-gray-900">{{ $courier->name }}</td>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $courier->contact_person ?? 'N/A' }}
                                            @if ($courier->phone)
                                                <div class="text-xs text-gray-500">{{ $courier->phone }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $courier->tracking_url ?? 'N/A' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $courier->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                {{ $courier->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.couriers.edit', $courier) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                                <form method="POST" action="{{ route('admin.couriers.destroy', $courier) }}" onsubmit="return confirm('Delete this courier?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-600 hover:text-rose-800">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No couriers found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $couriers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
