<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Generate Variants</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.products.variants.generate.store', $product) }}" class="space-y-6 p-6">
                    @csrf

                    <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">
                        Product: {{ $product->name }} | Base SKU: {{ $product->sku }} | Base price: {{ number_format((float) $product->price, 2) }}
                    </div>

                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                        Select multiple values under each attribute to generate every possible combination. Existing combinations are skipped automatically.
                    </div>

                    <div class="space-y-6">
                        @forelse ($variantAttributes as $attribute)
                            <div class="rounded-xl border border-gray-200 p-5">
                                <div class="mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $attribute->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $attribute->description ?: 'Choose one or more values.' }}</p>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($attribute->values as $value)
                                        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3">
                                            <input
                                                type="checkbox"
                                                name="attribute_values[{{ $attribute->id }}][]"
                                                value="{{ $value->id }}"
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                                @checked(collect(old("attribute_values.{$attribute->id}", []))->contains($value->id))
                                            >
                                            <span class="text-sm font-medium text-gray-700">{{ $value->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-gray-300 px-6 py-12 text-center text-gray-500">
                                No active variant attributes with values are ready for generation yet.
                            </div>
                        @endforelse
                    </div>

                    <x-input-error class="mt-2" :messages="$errors->get('attribute_values')" />

                    <div class="flex items-center gap-3">
                        <x-primary-button>Generate Variants</x-primary-button>
                        <a href="{{ route('admin.products.variants.index', $product) }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
