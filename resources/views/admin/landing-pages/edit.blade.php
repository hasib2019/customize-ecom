<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Landing Page</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.landing-pages.update', $landingPage) }}" class="space-y-6 p-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="name" value="Page Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $landingPage->name)" required />
                        </div>
                        <div>
                            <x-input-label for="slug" value="Slug" />
                            <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $landingPage->slug)" required />
                        </div>
                        <div>
                            <x-input-label for="eyebrow" value="Eyebrow" />
                            <x-text-input id="eyebrow" name="eyebrow" type="text" class="mt-1 block w-full" :value="old('eyebrow', $landingPage->eyebrow)" />
                        </div>
                        <div>
                            <x-input-label for="hero_title" value="Hero Title" />
                            <x-text-input id="hero_title" name="hero_title" type="text" class="mt-1 block w-full" :value="old('hero_title', $landingPage->hero_title)" required />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="hero_description" value="Hero Description" />
                            <textarea id="hero_description" name="hero_description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('hero_description', $landingPage->hero_description) }}</textarea>
                        </div>
                        <div>
                            <x-input-label for="primary_button_label" value="Primary Button Label" />
                            <x-text-input id="primary_button_label" name="primary_button_label" type="text" class="mt-1 block w-full" :value="old('primary_button_label', $landingPage->primary_button_label)" />
                        </div>
                        <div>
                            <x-input-label for="primary_button_url" value="Primary Button URL" />
                            <x-text-input id="primary_button_url" name="primary_button_url" type="text" class="mt-1 block w-full" :value="old('primary_button_url', $landingPage->primary_button_url)" />
                        </div>
                        <div>
                            <x-input-label for="secondary_button_label" value="Secondary Button Label" />
                            <x-text-input id="secondary_button_label" name="secondary_button_label" type="text" class="mt-1 block w-full" :value="old('secondary_button_label', $landingPage->secondary_button_label)" />
                        </div>
                        <div>
                            <x-input-label for="secondary_button_url" value="Secondary Button URL" />
                            <x-text-input id="secondary_button_url" name="secondary_button_url" type="text" class="mt-1 block w-full" :value="old('secondary_button_url', $landingPage->secondary_button_url)" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="feature_items_text" value="Feature Items" />
                            <textarea id="feature_items_text" name="feature_items_text" rows="8" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('feature_items_text', collect($landingPage->feature_items)->join(PHP_EOL)) }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">Add one feature card per line.</p>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="footer_note" value="Footer Note" />
                            <textarea id="footer_note" name="footer_note" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('footer_note', $landingPage->footer_note) }}</textarea>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-6">
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_home" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_home', $landingPage->is_home))>
                            <span class="text-sm font-medium text-gray-700">Use as Home Page</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_active', $landingPage->is_active))>
                            <span class="text-sm font-medium text-gray-700">Active</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Update Landing Page</x-primary-button>
                        <a href="{{ route('admin.landing-pages.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
