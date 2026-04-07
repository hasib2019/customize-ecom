<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Website Setup</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.website-settings.update') }}" class="space-y-6 p-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="site_name" value="Site Name" />
                            <x-text-input id="site_name" name="site_name" type="text" class="mt-1 block w-full" :value="old('site_name', $setting->site_name)" required />
                        </div>
                        <div>
                            <x-input-label for="site_tagline" value="Site Tagline" />
                            <x-text-input id="site_tagline" name="site_tagline" type="text" class="mt-1 block w-full" :value="old('site_tagline', $setting->site_tagline)" />
                        </div>
                        <div>
                            <x-input-label for="support_email" value="Support Email" />
                            <x-text-input id="support_email" name="support_email" type="email" class="mt-1 block w-full" :value="old('support_email', $setting->support_email)" />
                        </div>
                        <div>
                            <x-input-label for="support_phone" value="Support Phone" />
                            <x-text-input id="support_phone" name="support_phone" type="text" class="mt-1 block w-full" :value="old('support_phone', $setting->support_phone)" />
                        </div>
                        <div>
                            <x-input-label for="currency_code" value="Currency Code" />
                            <x-text-input id="currency_code" name="currency_code" type="text" class="mt-1 block w-full" :value="old('currency_code', $setting->currency_code)" required />
                        </div>
                        <div>
                            <x-input-label for="currency_symbol" value="Currency Symbol" />
                            <x-text-input id="currency_symbol" name="currency_symbol" type="text" class="mt-1 block w-full" :value="old('currency_symbol', $setting->currency_symbol)" required />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="address" value="Business Address" />
                            <textarea id="address" name="address" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $setting->address) }}</textarea>
                        </div>
                    </div>

                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="is_store_open" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('is_store_open', $setting->is_store_open))>
                        <span class="text-sm font-medium text-gray-700">Store Open</span>
                    </label>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Save Settings</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
