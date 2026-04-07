<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Color</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.colors.update', $color) }}" class="space-y-6 p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Color Name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $color->name)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="hex_code" value="Hex Code" />
                        <x-text-input id="hex_code" name="hex_code" type="text" class="mt-1 block w-full" :value="old('hex_code', $color->hex_code)" placeholder="#FFFFFF" />
                        <x-input-error class="mt-2" :messages="$errors->get('hex_code')" />
                    </div>

                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_active', $color->is_active))>
                        <span class="text-sm font-medium text-gray-700">Active</span>
                    </label>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Update Color</x-primary-button>
                        <a href="{{ route('admin.colors.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
