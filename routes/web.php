<?php

use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AttributeValueController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CourierController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductVariantGeneratorController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\PurchaseHistoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\StockAdjustmentController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\SupplierAnalyticsController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categories', CategoryController::class)
            ->except(['show'])
            ->middleware('permission:category.manage');

        Route::resource('brands', BrandController::class)
            ->except(['show'])
            ->middleware('permission:brand.manage');

        Route::resource('colors', ColorController::class)
            ->except(['show'])
            ->middleware('permission:color.manage');

        Route::resource('sizes', SizeController::class)
            ->except(['show'])
            ->middleware('permission:size.manage');

        Route::resource('attributes', AttributeController::class)
            ->except(['show'])
            ->middleware('permission:attribute.manage');

        Route::resource('attribute-values', AttributeValueController::class)
            ->except(['show'])
            ->middleware('permission:attribute.manage');

        Route::resource('suppliers', SupplierController::class)
            ->except(['show'])
            ->middleware('permission:supplier.manage');

        Route::resource('coupons', CouponController::class)
            ->middleware('permission:coupon.manage');

        Route::resource('couriers', CourierController::class)
            ->except(['show'])
            ->middleware('permission:courier.manage');

        Route::get('landing-pages', [LandingPageController::class, 'index'])
            ->name('landing-pages.index')
            ->middleware('permission:landing-page.view');
        Route::get('landing-pages/create', [LandingPageController::class, 'create'])
            ->name('landing-pages.create')
            ->middleware('permission:landing-page.create');
        Route::post('landing-pages', [LandingPageController::class, 'store'])
            ->name('landing-pages.store')
            ->middleware('permission:landing-page.create');
        Route::get('landing-pages/{landing_page}', [LandingPageController::class, 'show'])
            ->name('landing-pages.show')
            ->middleware('permission:landing-page.view');
        Route::get('landing-pages/{landing_page}/edit', [LandingPageController::class, 'edit'])
            ->name('landing-pages.edit')
            ->middleware('permission:landing-page.update');
        Route::put('landing-pages/{landing_page}', [LandingPageController::class, 'update'])
            ->name('landing-pages.update')
            ->middleware('permission:landing-page.update');
        Route::delete('landing-pages/{landing_page}', [LandingPageController::class, 'destroy'])
            ->name('landing-pages.destroy')
            ->middleware('permission:landing-page.delete');

        Route::get('purchase-history', [PurchaseHistoryController::class, 'index'])
            ->name('purchases.index')
            ->middleware('permission:inventory.manage');

        Route::get('reports', [ReportController::class, 'index'])
            ->name('reports.index')
            ->middleware('permission:report.view');

        Route::get('website-settings', [WebsiteSettingController::class, 'edit'])
            ->name('website-settings.edit')
            ->middleware('permission:setting.manage');
        Route::put('website-settings', [WebsiteSettingController::class, 'update'])
            ->name('website-settings.update')
            ->middleware('permission:setting.manage');

        Route::get('orders', [OrderController::class, 'index'])
            ->name('orders.index')
            ->middleware('permission:order.view');
        Route::get('orders/create', [OrderController::class, 'create'])
            ->name('orders.create')
            ->middleware('permission:order.create');
        Route::post('orders', [OrderController::class, 'store'])
            ->name('orders.store')
            ->middleware('permission:order.create');
        Route::get('orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show')
            ->middleware('permission:order.view');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.update-status')
            ->middleware('permission:order.update');
        Route::patch('orders/{order}/delivery', [OrderController::class, 'updateDelivery'])
            ->name('orders.update-delivery')
            ->middleware('permission:delivery.manage');

        Route::get('invoices', [InvoiceController::class, 'index'])
            ->name('invoices.index')
            ->middleware('permission:invoice.view');
        Route::post('orders/{order}/invoice', [InvoiceController::class, 'generate'])
            ->name('invoices.generate')
            ->middleware('permission:invoice.generate');
        Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])
            ->name('invoices.show')
            ->middleware('permission:invoice.view');
        Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])
            ->name('invoices.print')
            ->middleware('permission:invoice.view');
        Route::get('invoices/{invoice}/export', [InvoiceController::class, 'export'])
            ->name('invoices.export')
            ->middleware('permission:invoice.view');
        Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])
            ->name('invoices.update-status')
            ->middleware('permission:invoice.generate');

        Route::get('supplier-analytics', [SupplierAnalyticsController::class, 'index'])
            ->name('suppliers.analytics')
            ->middleware('permission:supplier.manage');

        Route::get('products', [ProductController::class, 'index'])
            ->name('products.index')
            ->middleware('permission:product.view');
        Route::get('products/create', [ProductController::class, 'create'])
            ->name('products.create')
            ->middleware('permission:product.create');
        Route::post('products', [ProductController::class, 'store'])
            ->name('products.store')
            ->middleware('permission:product.create');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit')
            ->middleware('permission:product.update');
        Route::put('products/{product}', [ProductController::class, 'update'])
            ->name('products.update')
            ->middleware('permission:product.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy')
            ->middleware('permission:product.delete');

        Route::get('products/{product}/images', [ProductImageController::class, 'index'])
            ->name('products.images.index')
            ->middleware('permission:product.view');
        Route::get('products/{product}/images/create', [ProductImageController::class, 'create'])
            ->name('products.images.create')
            ->middleware('permission:product.update');
        Route::post('products/{product}/images', [ProductImageController::class, 'store'])
            ->name('products.images.store')
            ->middleware('permission:product.update');
        Route::put('products/{product}/images/{image}', [ProductImageController::class, 'update'])
            ->name('products.images.update')
            ->middleware('permission:product.update');
        Route::post('products/{product}/images/{image}/primary', [ProductImageController::class, 'makePrimary'])
            ->name('products.images.primary')
            ->middleware('permission:product.update');
        Route::delete('products/{product}/images/{image}', [ProductImageController::class, 'destroy'])
            ->name('products.images.destroy')
            ->middleware('permission:product.update');

        Route::get('products/{product}/variants', [ProductVariantController::class, 'index'])
            ->name('products.variants.index')
            ->middleware('permission:product.view');
        Route::post('products/{product}/variants/bulk-update', [ProductVariantController::class, 'bulkUpdate'])
            ->name('products.variants.bulk-update')
            ->middleware('permission:product.update');
        Route::get('products/{product}/variants/generate', [ProductVariantGeneratorController::class, 'create'])
            ->name('products.variants.generate')
            ->middleware('permission:product.update');
        Route::post('products/{product}/variants/generate', [ProductVariantGeneratorController::class, 'store'])
            ->name('products.variants.generate.store')
            ->middleware('permission:product.update');
        Route::post('products/{product}/variants/regenerate', [ProductVariantGeneratorController::class, 'regenerate'])
            ->name('products.variants.regenerate')
            ->middleware('permission:product.update');
        Route::get('products/{product}/variants/create', [ProductVariantController::class, 'create'])
            ->name('products.variants.create')
            ->middleware('permission:product.update');
        Route::post('products/{product}/variants', [ProductVariantController::class, 'store'])
            ->name('products.variants.store')
            ->middleware('permission:product.update');
        Route::get('products/{product}/variants/{variant}/edit', [ProductVariantController::class, 'edit'])
            ->name('products.variants.edit')
            ->middleware('permission:product.update');
        Route::put('products/{product}/variants/{variant}', [ProductVariantController::class, 'update'])
            ->name('products.variants.update')
            ->middleware('permission:product.update');
        Route::delete('products/{product}/variants/{variant}', [ProductVariantController::class, 'destroy'])
            ->name('products.variants.destroy')
            ->middleware('permission:product.update');

        Route::get('products/{product}/stock-adjustments', [StockAdjustmentController::class, 'index'])
            ->name('products.stock-adjustments.index')
            ->middleware('permission:inventory.manage');
        Route::get('products/{product}/stock-adjustments/create', [StockAdjustmentController::class, 'create'])
            ->name('products.stock-adjustments.create')
            ->middleware('permission:inventory.manage');
        Route::post('products/{product}/stock-adjustments', [StockAdjustmentController::class, 'store'])
            ->name('products.stock-adjustments.store')
            ->middleware('permission:inventory.manage');
    });

require __DIR__.'/auth.php';
