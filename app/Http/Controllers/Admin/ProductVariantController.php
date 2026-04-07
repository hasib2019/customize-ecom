<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ProductVariantController extends Controller
{
    public function index(Product $product): View
    {
        return view('admin.product-variants.index', [
            'product' => $product->load(['variants.color', 'variants.size', 'variants.attributeValues.attribute']),
        ]);
    }

    public function create(Product $product): View
    {
        return view('admin.product-variants.create', [
            'product' => $product,
            'variant' => new ProductVariant(),
            'colors' => Color::where('is_active', true)->orderBy('name')->get(),
            'sizes' => Size::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request, $product);

        $variant = $product->variants()->create($data);

        if ($variant->is_default) {
            $product->variants()->whereKeyNot($variant->id)->update(['is_default' => false]);
        }

        if ($variant->stock_quantity > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'user_id' => $request->user()->id,
                'type' => 'variant_opening',
                'quantity' => $variant->stock_quantity,
                'previous_stock' => 0,
                'new_stock' => $variant->stock_quantity,
                'note' => 'Opening stock from variant creation.',
            ]);
        }

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('success', 'Product variant created successfully.');
    }

    public function edit(Product $product, ProductVariant $variant): View
    {
        abort_if($variant->product_id !== $product->id, 404);

        return view('admin.product-variants.edit', [
            'product' => $product,
            'variant' => $variant,
            'colors' => Color::where('is_active', true)->orderBy('name')->get(),
            'sizes' => Size::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_if($variant->product_id !== $product->id, 404);

        $previousStock = $variant->stock_quantity;
        $variant->update($this->validatedData($request, $product, $variant));

        if ($variant->is_default) {
            $product->variants()->whereKeyNot($variant->id)->update(['is_default' => false]);
        }

        if ($variant->stock_quantity !== $previousStock) {
            StockMovement::create([
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'user_id' => $request->user()->id,
                'type' => 'variant_adjustment',
                'quantity' => $variant->stock_quantity - $previousStock,
                'previous_stock' => $previousStock,
                'new_stock' => $variant->stock_quantity,
                'note' => 'Stock adjusted from variant edit screen.',
            ]);
        }

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('success', 'Product variant updated successfully.');
    }

    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_if($variant->product_id !== $product->id, 404);

        $variant->delete();

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('success', 'Product variant deleted successfully.');
    }

    public function bulkUpdate(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'variant_ids' => ['required', 'array', 'min:1'],
            'variant_ids.*' => ['integer'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'status_action' => ['required', 'in:keep,activate,deactivate,delete'],
            'default_variant_id' => ['nullable', 'integer'],
        ]);

        $variants = $product->variants()
            ->whereIn('id', $validated['variant_ids'])
            ->get();

        if ($variants->isEmpty()) {
            return back()->withErrors([
                'variant_ids' => 'Select at least one valid variant.',
            ])->withInput();
        }

        if (($validated['sale_price'] ?? null) !== null && ($validated['price'] ?? $product->price) < $validated['sale_price']) {
            return back()->withErrors([
                'sale_price' => 'Sale price cannot be greater than the applied regular price.',
            ])->withInput();
        }

        if ($validated['status_action'] === 'delete') {
            $selectedIds = $variants->pluck('id');
            $defaultDeleted = $variants->contains(fn ($variant) => $variant->is_default);

            $product->variants()->whereIn('id', $selectedIds)->delete();

            if ($defaultDeleted && $product->variants()->where('is_default', true)->doesntExist()) {
                $product->variants()->oldest('id')->limit(1)->update(['is_default' => true]);
            }

            if ($product->variants()->doesntExist()) {
                $product->update(['has_variants' => false]);
            }

            return redirect()
                ->route('admin.products.variants.index', $product)
                ->with('success', 'Selected variants deleted successfully.');
        }

        foreach ($variants as $variant) {
            $updates = [];

            if ($request->filled('price')) {
                $updates['price'] = $validated['price'];
            }

            if ($request->filled('sale_price')) {
                $updates['sale_price'] = $validated['sale_price'];
            }

            if ($validated['status_action'] === 'activate') {
                $updates['is_active'] = true;
            }

            if ($validated['status_action'] === 'deactivate') {
                $updates['is_active'] = false;
            }

            if ($updates !== []) {
                $variant->update($updates);
            }
        }

        if (($validated['default_variant_id'] ?? null) !== null) {
            $defaultVariant = $product->variants()->find($validated['default_variant_id']);

            if ($defaultVariant && $variants->contains('id', $defaultVariant->id)) {
                $product->variants()->update(['is_default' => false]);
                $defaultVariant->update(['is_default' => true]);
            }
        }

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('success', 'Selected variants updated successfully.');
    }

    private function validatedData(Request $request, Product $product, ?ProductVariant $variant = null): array
    {
        $validated = $request->validate([
            'color_id' => ['nullable', 'exists:colors,id'],
            'size_id' => ['nullable', 'exists:sizes,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', Rule::unique('product_variants', 'sku')->ignore($variant?->id)],
            'barcode' => ['nullable', 'string', 'max:100', Rule::unique('product_variants', 'barcode')->ignore($variant?->id)],
            'price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_default' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['name'] = $validated['name'] ?? trim(collect([
            optional(Color::find($validated['color_id'] ?? null))->name,
            optional(Size::find($validated['size_id'] ?? null))->name,
        ])->filter()->join(' / '));
        $validated['price'] = $validated['price'] ?? $product->price;
        $validated['stock_quantity'] = $validated['stock_quantity'] ?? 0;
        $validated['is_default'] = $request->boolean('is_default');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
