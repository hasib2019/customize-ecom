<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Landing Page Details</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $landingPage->name }}</p>
            </div>
            <a href="{{ route('admin.landing-pages.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Back to Landing Pages</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="space-y-4 p-6 text-sm text-gray-700">
                    <div><span class="font-medium">Name:</span> {{ $landingPage->name }}</div>
                    <div><span class="font-medium">Slug:</span> {{ $landingPage->slug }}</div>
                    <div><span class="font-medium">Eyebrow:</span> {{ $landingPage->eyebrow ?? 'N/A' }}</div>
                    <div><span class="font-medium">Hero Title:</span> {{ $landingPage->hero_title }}</div>
                    <div><span class="font-medium">Hero Description:</span> {{ $landingPage->hero_description ?? 'N/A' }}</div>
                    <div><span class="font-medium">Primary Button:</span> {{ $landingPage->primary_button_label ?? 'N/A' }}{{ $landingPage->primary_button_url ? ' | '.$landingPage->primary_button_url : '' }}</div>
                    <div><span class="font-medium">Secondary Button:</span> {{ $landingPage->secondary_button_label ?? 'N/A' }}{{ $landingPage->secondary_button_url ? ' | '.$landingPage->secondary_button_url : '' }}</div>
                    <div><span class="font-medium">Home Page:</span> {{ $landingPage->is_home ? 'Yes' : 'No' }}</div>
                    <div><span class="font-medium">Status:</span> {{ $landingPage->is_active ? 'Active' : 'Inactive' }}</div>
                    <div>
                        <span class="font-medium">Feature Items:</span>
                        <div class="mt-2 space-y-1">
                            @forelse ($landingPage->feature_items ?? [] as $item)
                                <div>{{ $item }}</div>
                            @empty
                                <div>N/A</div>
                            @endforelse
                        </div>
                    </div>
                    <div><span class="font-medium">Footer Note:</span> {{ $landingPage->footer_note ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
