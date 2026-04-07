<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ProductImageController extends Controller
{
    public function index(Product $product): View
    {
        return view('admin.product-images.index', [
            'product' => $product->load(['images.variant', 'variants.images']),
        ]);
    }

    public function create(Product $product): View
    {
        return view('admin.product-images.create', [
            'product' => $product->load('variants'),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'image' => ['required', 'image', 'max:2048'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        if (($validated['product_variant_id'] ?? null) !== null) {
            abort_unless($product->variants()->whereKey($validated['product_variant_id'])->exists(), 404);
        }

        $path = $request->file('image')->store('product-images', 'public');

        $isPrimary = $request->has('is_primary');

        if ($isPrimary) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        }

        $product->images()->create([
            'product_variant_id' => $validated['product_variant_id'] ?? null,
            'path' => $path,
            'alt_text' => $validated['alt_text'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_primary' => $isPrimary,
        ]);

        return redirect()
            ->route('admin.products.images.index', $product)
            ->with('success', 'Product image uploaded successfully.');
    }

    public function update(Request $request, Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $validated = $request->validate([
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if (($validated['product_variant_id'] ?? null) !== null) {
            abort_unless($product->variants()->whereKey($validated['product_variant_id'])->exists(), 404);
        }

        $image->update([
            'product_variant_id' => $validated['product_variant_id'] ?? null,
            'alt_text' => $validated['alt_text'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.products.images.index', $product)
            ->with('success', 'Product image updated successfully.');
    }

    public function makePrimary(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        ProductImage::whereKey($image->id)->update(['is_primary' => true]);

        return redirect()
            ->route('admin.products.images.index', $product)
            ->with('success', 'Primary image updated successfully.');
    }

    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return redirect()
            ->route('admin.products.images.index', $product)
            ->with('success', 'Product image deleted successfully.');
    }
}
