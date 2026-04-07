<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg lg:col-span-2">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold">Project Overview</h3>
                        <p class="mt-2 text-sm text-gray-600">
                            This starter is prepared for a multi-module ecommerce platform with backend-managed
                            landing pages, catalog management, RBAC, POS, reporting, courier operations,
                            orders, coupons, invoices, and delivery tracking.
                        </p>

                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            @foreach ([
                                'Landing Pages',
                                'Products & Catalog',
                                'Users & Roles',
                                'POS',
                                'Reports',
                                'Website Setup',
                                'Courier',
                                'Orders',
                                'Coupons',
                                'Invoices',
                                'Deliveries',
                                'Inventory',
                            ] as $module)
                                <div class="rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700">
                                    {{ $module }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold">Your Access</h3>
                        <p class="mt-2 text-sm text-gray-600">
                            Signed in as <span class="font-medium">{{ auth()->user()->name }}</span>
                        </p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @forelse (auth()->user()->getRoleNames() as $role)
                                <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                                    {{ $role }}
                                </span>
                            @empty
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                    No role assigned
                                </span>
                            @endforelse
                        </div>

                        <div class="mt-6 rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                            Default seeded admin:
                            <div class="mt-2 font-medium text-gray-900">admin@superfirst.test</div>
                            <div class="font-medium text-gray-900">password</div>
                        </div>

                        <div class="mt-6 space-y-3">
                            <a href="{{ route('admin.products.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Products
                            </a>
                            <a href="{{ route('admin.orders.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Orders
                            </a>
                            <a href="{{ route('admin.coupons.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Coupons
                            </a>
                            <a href="{{ route('admin.invoices.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Invoices
                            </a>
                            <a href="{{ route('admin.couriers.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Couriers
                            </a>
                            <a href="{{ route('admin.landing-pages.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Landing Pages
                            </a>
                            <a href="{{ route('admin.reports.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                View Reports
                            </a>
                            <a href="{{ route('admin.website-settings.edit') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Website Setup
                            </a>
                            <a href="{{ route('admin.purchases.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Purchase History
                            </a>
                            <a href="{{ route('admin.suppliers.analytics') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Supplier Analytics
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Categories
                            </a>
                            <a href="{{ route('admin.brands.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Brands
                            </a>
                            <a href="{{ route('admin.colors.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Colors
                            </a>
                            <a href="{{ route('admin.sizes.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Sizes
                            </a>
                            <a href="{{ route('admin.attributes.index') }}" class="block rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:border-indigo-300 hover:text-indigo-700">
                                Manage Attributes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
