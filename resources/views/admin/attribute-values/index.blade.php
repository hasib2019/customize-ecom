<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Attribute Values</h2>
            <a href="{{ route('admin.attribute-values.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Add Attribute Value
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Attribute</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Name</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Value</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Order</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse ($attributeValues as $attributeValue)
                                    <tr>
                                        <td class="px-4 py-3 text-gray-600">{{ $attributeValue->attribute->name }}</td>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $attributeValue->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $attributeValue->slug }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $attributeValue->value ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $attributeValue->sort_order }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $attributeValue->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                {{ $attributeValue->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.attribute-values.edit', $attributeValue) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                                <form method="POST" action="{{ route('admin.attribute-values.destroy', $attributeValue) }}" onsubmit="return confirm('Delete this attribute value?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-600 hover:text-rose-800">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">No attribute values found yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $attributeValues->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
